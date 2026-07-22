<?php
/**
 * User and Authentication Data Model
 * Manages user accounts, secure authentication, password hashing, and profiles
 */

class UserModel {
    private $db;
    private $table = 'users';

    public function __construct() {
        $this->db = new Database();
    }

    // Register a new user
    public function register($data) {
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

        $this->db->query("INSERT INTO " . $this->table . " (username, password, full_name, email, phone, address, role) VALUES (:username, :password, :full_name, :email, :phone, :address, 'user')");
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':password', $hashed_password);
        $this->db->bind(':full_name', $data['full_name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone'] ?? null);
        $this->db->bind(':address', $data['address'] ?? null);

        return $this->db->execute();
    }

    // Login authenticating
    public function login($username, $password) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE username = :username OR email = :username");
        $this->db->bind(':username', $username);
        $row = $this->db->single();

        if ($row) {
            if (password_verify($password, $row['password'])) {
                return $row; // Correct password
            }
            return 'wrong_password'; // Password salah
        }
        return 'user_not_found'; // User atau email tidak terdaftar
    }

    // Get user by ID
    public function getUserById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Check if username already exists
    public function isUsernameExists($username) {
        $this->db->query("SELECT id FROM " . $this->table . " WHERE username = :username");
        $this->db->bind(':username', $username);
        $this->db->execute();
        return $this->db->rowCount() > 0;
    }

    // Check if email already exists
    public function isEmailExists($email) {
        $this->db->query("SELECT id FROM " . $this->table . " WHERE email = :email");
        $this->db->bind(':email', $email);
        $this->db->execute();
        return $this->db->rowCount() > 0;
    }

    // Update user profile details
    public function updateProfile($id, $data) {
        $this->db->query("UPDATE " . $this->table . " SET full_name = :full_name, email = :email, phone = :phone, address = :address WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':full_name', $data['full_name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        return $this->db->execute();
    }

    // Update user password
    public function updatePassword($id, $new_password) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $this->db->query("UPDATE " . $this->table . " SET password = :password WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':password', $hashed_password);
        return $this->db->execute();
    }

    // Get total active users (Admin statistic)
    public function getTotalUsers() {
        $this->db->query("SELECT COUNT(*) as total FROM " . $this->table . " WHERE role = 'user'");
        $row = $this->db->single();
        return $row['total'];
    }
}
