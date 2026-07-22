<?php
/**
 * Core Controller Base Class
 * Provides base actions for rendering views and instantiating data models
 */

class Controller {
    // Instantiate a model class
    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    // Render a view page with dynamic data
    public function view($view, $data = []) {
        if (file_exists('../app/views/' . $view . '.php')) {
            require_once '../app/views/' . $view . '.php';
        } else {
            die("View file: " . $view . " does not exist.");
        }
    }

    // JSON API response helper
    public function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // CSRF Protection validation
    public function validateCSRF() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                header('HTTP/1.1 403 Forbidden');
                die('CSRF Token Validation Failed!');
            }
        }
    }

    // XSS Protection input cleaner
    public function sanitize($input) {
        if (is_array($input)) {
            foreach ($input as $key => $value) {
                $input[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
            }
            return $input;
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}
