<?php
namespace App\Core;

use League\Plates\Engine;

class Controller {
    protected $views;
    protected $db;

    public function __construct() {
        $this->views = new Engine(__DIR__ . '/../Views');
        $this->db = Database::getInstance()->getConnection();
        $this->views->registerFunction('auth', function() {
            return \App\Middleware\Auth::user();
        });
        
        $this->views->registerFunction('csrf_field', function() {
            return '<input type="hidden" name="csrf_token" value="' . \App\Middleware\CSRF::generate() . '">';
        });
    }

    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect($url) {
        header("Location: $url");
        exit;
    }

    protected function validateCsrf() {
        if (!\App\Middleware\CSRF::validate($_POST['csrf_token'] ?? '')) {
            die('CSRF validation failed');
        }
    }
}