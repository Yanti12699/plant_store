<?php
/**
 * Voucher/Promo Code Data Model
 * Validates discounts, dates, minimum buy thresholds, and manages active codes
 */

class VoucherModel {
    private $db;
    private $table = 'vouchers';

    public function __construct() {
        $this->db = new Database();
    }

    // Get all vouchers
    public function getAllVouchers() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY expires_at DESC");
        return $this->db->resultSet();
    }

    // Get a voucher by ID
    public function getVoucherById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Validate if voucher is usable
    public function checkVoucher($code, $purchaseAmount) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE code = :code AND is_active = 1 LIMIT 1");
        $this->db->bind(':code', strtoupper($code));
        $voucher = $this->db->single();

        if (!$voucher) {
            return ['status' => false, 'message' => 'Kode voucher tidak valid.'];
        }

        // Check expiry
        $today = date('Y-m-d');
        if ($voucher['expires_at'] < $today) {
            return ['status' => false, 'message' => 'Voucher telah kedaluwarsa.'];
        }

        // Check minimum purchase
        if ($purchaseAmount < $voucher['min_purchase']) {
            return [
                'status' => false, 
                'message' => 'Minimal belanja untuk voucher ini adalah Rp' . number_format($voucher['min_purchase'], 0, ',', '.')
            ];
        }

        // Success - calculate discount
        $discount = ($voucher['discount_percent'] / 100) * $purchaseAmount;
        if ($discount > $voucher['max_discount']) {
            $discount = $voucher['max_discount'];
        }

        return [
            'status' => true,
            'voucher_id' => $voucher['id'],
            'code' => $voucher['code'],
            'discount_percent' => $voucher['discount_percent'],
            'discount_amount' => $discount,
            'message' => 'Voucher berhasil diterapkan!'
        ];
    }

    // Add new voucher
    public function addVoucher($data) {
        $this->db->query("INSERT INTO " . $this->table . " (code, discount_percent, max_discount, min_purchase, expires_at, is_active) VALUES (:code, :discount_percent, :max_discount, :min_purchase, :expires_at, :is_active)");
        $this->db->bind(':code', strtoupper($data['code']));
        $this->db->bind(':discount_percent', $data['discount_percent']);
        $this->db->bind(':max_discount', $data['max_discount']);
        $this->db->bind(':min_purchase', $data['min_purchase']);
        $this->db->bind(':expires_at', $data['expires_at']);
        $this->db->bind(':is_active', $data['is_active']);
        return $this->db->execute();
    }

    // Update voucher
    public function updateVoucher($id, $data) {
        $this->db->query("UPDATE " . $this->table . " SET code = :code, discount_percent = :discount_percent, max_discount = :max_discount, min_purchase = :min_purchase, expires_at = :expires_at, is_active = :is_active WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':code', strtoupper($data['code']));
        $this->db->bind(':discount_percent', $data['discount_percent']);
        $this->db->bind(':max_discount', $data['max_discount']);
        $this->db->bind(':min_purchase', $data['min_purchase']);
        $this->db->bind(':expires_at', $data['expires_at']);
        $this->db->bind(':is_active', $data['is_active']);
        return $this->db->execute();
    }

    // Delete voucher
    public function deleteVoucher($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
