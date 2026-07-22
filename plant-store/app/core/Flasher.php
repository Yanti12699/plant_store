<?php
/**
 * Session Flasher Alert Helper
 * Remembers message variables in standard session storage, useful for redirect alerts.
 */

class Flasher {
    // Set a flash message
    public static function setFlash($message, $type, $title = 'Notifikasi') {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type, // 'success', 'error', 'warning', 'info'
            'title' => $title
        ];
    }

    // Display and clear the flash message
    public static function flash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            echo "
            <script>
                Swal.fire({
                    icon: '{$flash['type']}',
                    title: '{$flash['title']}',
                    text: '{$flash['message']}',
                    confirmButtonColor: '#10b981'
                });
            </script>
            ";
            unset($_SESSION['flash']);
        }
    }
}
