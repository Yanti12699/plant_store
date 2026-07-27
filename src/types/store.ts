export interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
}

export interface Product {
  id: number;
  category_id: number;
  name: string;
  slug: string;
  price: number;
  description: string;
  care_instructions: string;
  image_url: string;
  stock: number;
  is_flash_sale: boolean;
  flash_sale_price?: number | null;
  is_best_seller: boolean;
  is_premium: boolean;
}

export interface Voucher {
  id: number;
  code: string;
  discount_percent: number;
  max_discount: number;
  min_purchase: number;
  expires_at: string;
  is_active: boolean;
}

export interface OrderItem {
  product_id: number;
  name: string;
  price: number;
  quantity: number;
  image_url: string;
}

export interface Order {
  id: number;
  order_code: string;
  user_id: number;
  recipient_name: string;
  recipient_phone: string;
  shipping_address: string;
  shipping_city: string;
  courier: string;
  shipping_cost: number;
  discount_amount: number;
  subtotal: number;
  total_payment: number;
  payment_method: string;
  payment_status: 'pending' | 'paid' | 'failed';
  order_status: 'pending' | 'processing' | 'shipped' | 'completed' | 'cancelled';
  tracking_number?: string | null;
  payment_proof?: string | null;
  created_at: string;
}

export interface Article {
  id: number;
  title: string;
  slug: string;
  content: string;
  image_url: string;
  author: string;
  is_published: boolean;
  created_at: string;
}

export interface FAQ {
  id: number;
  question: string;
  answer: string;
}

export interface Testimonial {
  id: number;
  name: string;
  rating: number;
  comment: string;
}

export interface Settings {
  app_name: string;
  app_description: string;
  bank_name: string;
  bank_account_no: string;
  bank_recipient: string;
  qris_url: string;
  ewallet_no: string;
  whatsapp_no: string;
  address: string;
  shipping_cost_flat: number;
flash_sale_start_time?: string;
  flash_sale_end_time?: string;
  flash_sale_active?: boolean;
}
