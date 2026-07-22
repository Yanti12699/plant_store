<?php
/**
 * Order Data Model
 * Handles checkout transactions, order-items mappings, status flows, and reports
 */

class OrderModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Process a full Checkout transaction safely using PDO Transactions
    public function createOrder($orderData, $cartItems) {
        try {
            $this->db->beginTransaction();

            // 1. Insert Order details
            $sqlOrder = "INSERT INTO orders 
                         (order_code, user_id, recipient_name, recipient_phone, shipping_address, shipping_city, courier, shipping_cost, discount_amount, subtotal, total_payment, payment_method, payment_status, order_status) 
                         VALUES 
                         (:order_code, :user_id, :recipient_name, :recipient_phone, :shipping_address, :shipping_city, :courier, :shipping_cost, :discount_amount, :subtotal, :total_payment, :payment_method, :payment_status, 'pending')";
            
            $this->db->query($sqlOrder);
            $this->db->bind(':order_code', $orderData['order_code']);
            $this->db->bind(':user_id', $orderData['user_id']);
            $this->db->bind(':recipient_name', $orderData['recipient_name']);
            $this->db->bind(':recipient_phone', $orderData['recipient_phone']);
            $this->db->bind(':shipping_address', $orderData['shipping_address']);
            $this->db->bind(':shipping_city', $orderData['shipping_city']);
            $this->db->bind(':courier', $orderData['courier']);
            $this->db->bind(':shipping_cost', $orderData['shipping_cost']);
            $this->db->bind(':discount_amount', $orderData['discount_amount']);
            $this->db->bind(':subtotal', $orderData['subtotal']);
            $this->db->bind(':total_payment', $orderData['total_payment']);
            $this->db->bind(':payment_method', $orderData['payment_method']);
            $this->db->bind(':payment_status', $orderData['payment_status']);
            $this->db->execute();

            $orderId = $this->db->lastInsertId();

            // 2. Insert order items and reduce stock
            $sqlItem = "INSERT INTO order_items 
                        (order_id, product_id, quantity, price, total_price) 
                        VALUES 
                        (:order_id, :product_id, :quantity, :price, :total_price)";
            
            $sqlUpdateStock = "UPDATE products SET stock = stock - :qty WHERE id = :product_id AND stock >= :qty";

            foreach ($cartItems as $item) {
                // Insert Item
                $this->db->query($sqlItem);
                $this->db->bind(':order_id', $orderId);
                $this->db->bind(':product_id', $item['id']);
                $this->db->bind(':quantity', $item['qty']);
                $this->db->bind(':price', $item['price']);
                $this->db->bind(':total_price', $item['price'] * $item['qty']);
                $this->db->execute();

                // Reduce Product Stock
                $this->db->query($sqlUpdateStock);
                $this->db->bind(':product_id', $item['id']);
                $this->db->bind(':qty', $item['qty']);
                $this->db->execute();
            }

            $this->db->commit();
            return $orderId;

        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // Get orders by user ID
    public function getOrdersByUserId($userId) {
        $this->db->query("SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC");
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    // Get order by Order Code
    public function getOrderByCode($code) {
        $this->db->query("SELECT o.*, u.full_name, u.email 
                          FROM orders o 
                          JOIN users u ON o.user_id = u.id 
                          WHERE o.order_code = :code");
        $this->db->bind(':code', $code);
        return $this->db->single();
    }

    // Get items for a specific order
    public function getOrderItems($orderId) {
        $this->db->query("SELECT oi.*, p.name, p.image_url 
                          FROM order_items oi 
                          JOIN products p ON oi.product_id = p.id 
                          WHERE oi.order_id = :order_id");
        $this->db->bind(':order_id', $orderId);
        return $this->db->resultSet();
    }

    // Get all orders (Admin dashboard)
    public function getAllOrders($status = '') {
        $sql = "SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id";
        if (!empty($status)) {
            $sql .= " WHERE o.order_status = :status";
        }
        $sql .= " ORDER BY o.created_at DESC";

        $this->db->query($sql);
        if (!empty($status)) {
            $this->db->bind(':status', $status);
        }
        return $this->db->resultSet();
    }

    // Update payment status (Admin action)
    public function updatePaymentStatus($orderId, $status) {
        $this->db->query("UPDATE orders SET payment_status = :status WHERE id = :id");
        $this->db->bind(':id', $orderId);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    // Update order status & Input Resi (Admin action)
    public function updateOrderStatus($orderId, $status, $trackingNumber = null) {
        if ($trackingNumber !== null) {
            $this->db->query("UPDATE orders SET order_status = :status, tracking_number = :resi WHERE id = :id");
            $this->db->bind(':resi', $trackingNumber);
        } else {
            $this->db->query("UPDATE orders SET order_status = :status WHERE id = :id");
        }
        $this->db->bind(':id', $orderId);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    // Get revenue reports (Admin statistic)
    public function getRevenueReport($startDate, $endDate) {
        $this->db->query("SELECT SUM(total_payment) as revenue, COUNT(*) as total_orders, DATE(created_at) as date 
                          FROM orders 
                          WHERE payment_status = 'paid' AND DATE(created_at) BETWEEN :start AND :end 
                          GROUP BY DATE(created_at) 
                          ORDER BY DATE(created_at) ASC");
        $this->db->bind(':start', $startDate);
        $this->db->bind(':end', $endDate);
        return $this->db->resultSet();
    }

    // Get summary of total sales (Admin home page counter cards)
    public function getSalesSummary() {
        $this->db->query("SELECT 
                            SUM(CASE WHEN payment_status = 'paid' THEN total_payment ELSE 0 END) as total_earnings,
                            COUNT(*) as total_orders,
                            SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                            SUM(CASE WHEN order_status = 'processing' THEN 1 ELSE 0 END) as processing_orders
                          FROM orders");
        return $this->db->single();
    }
}
