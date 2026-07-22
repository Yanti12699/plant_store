<?php
/**
 * Front Controller (Single Point of Entry)
 * Boots and initializes all system files
 */

// Load Configuration and Constants
require_once '../config/config.php';

// Auto-register core classes
spl_autoload_register(function ($class_name) {
    $core_path = '../app/core/' . $class_name . '.php';
    if (file_exists($core_path)) {
        require_once $core_path;
    }
});

// Launch Routing Engine
$app = new App();
