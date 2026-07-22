<?php
/**
 * Setting Data Model
 * Persists app-wide administrator settings like bank details, QRIS links, WhatsApp helplines, shipping rates
 */

class SettingModel {
    private $db;
    private $table = 'settings';

    public function __construct() {
        $this->db = new Database();
    }

    // Get all settings (always single record with ID 1)
    public function getSettings() {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = 1 LIMIT 1");
        $settings = $this->db->single();

        // If not seeded yet, seed defaults
        if (!$settings) {
            $this->db->query("INSERT INTO " . $this->table . " (id) VALUES (1)");
            $this->db->execute();
            
            $this->db->query("SELECT * FROM " . $this->table . " WHERE id = 1 LIMIT 1");
            $settings = $this->db->single();
        }

        return $settings;
    }

    // Update settings
    public function updateSettings($data) {
        $sql = "UPDATE " . $this->table . " SET 
                app_name = :app_name,
                app_description = :app_description,
                bank_name = :bank_name,
                bank_account_no = :bank_account_no,
                bank_recipient = :bank_recipient,
                qris_url = :qris_url,
                ewallet_no = :ewallet_no,
                whatsapp_no = :whatsapp_no,
                address = :address,
                shipping_cost_flat = :shipping_cost_flat
                WHERE id = 1";
        
        $this->db->query($sql);
        $this->db->bind(':app_name', $data['app_name']);
        $this->db->bind(':app_description', $data['app_description']);
        $this->db->bind(':bank_name', $data['bank_name']);
        $this->db->bind(':bank_account_no', $data['bank_account_no']);
        $this->db->bind(':bank_recipient', $data['bank_recipient']);
        $this->db->bind(':qris_url', $data['qris_url']);
        $this->db->bind(':ewallet_no', $data['ewallet_no']);
        $this->db->bind(':whatsapp_no', $data['whatsapp_no']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':shipping_cost_flat', $data['shipping_cost_flat']);

        return $this->db->execute();
    }
}
