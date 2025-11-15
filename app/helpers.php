<?php

use App\Middleware\Auth;

if (!function_exists('auth')) {
    function auth() {
        return Auth::user();
    }
}

if (!function_exists('is_admin')) {
    function is_admin() {
        return Auth::isAdmin();
    }
}

if (!function_exists('redirect')) {
    function redirect($url) {
        header("Location: $url");
        exit;
    }
}

if (!function_exists('old')) {
    function old($key, $default = '') {
        return $_SESSION['old'][$key] ?? $default;
    }
}

if (!function_exists('session_get_once')) {
    function session_get_once($key, $default = null) {
        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);
        return $value;
    }
}

if (!function_exists('collect')) {
    function collect($array) {
        return new class($array ?: []) {
            private $items = [];

            public function __construct($array) {
                $this->items = $array;
            }

            public function count() {
                return count($this->items);
            }

            public function first() {
                return $this->items[0] ?? null;
            }

            public function where($key, $value) {
                $filtered = array_filter($this->items, function($item) use ($key, $value) {
                    if (is_object($item)) {
                        return $item->$key == $value;
                    } else {
                        return $item[$key] == $value;
                    }
                });
                return new self(array_values($filtered));
            }

            public function toArray() {
                return $this->items;
            }
        };
    }
}

if (!function_exists('asset')) {
    function asset($path) {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('route')) {
    function route($name, $params = []) {
       
        return $name . (!empty($params) ? '?' . http_build_query($params) : '');
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field() {
        return '<input type="hidden" name="csrf_token" value="' . ($_SESSION['csrf_token'] ?? '') . '">';
    }
}
if (!function_exists('getStatusBadgeClass')) {
    function getStatusBadgeClass($status) {
        switch ($status) {
            case 'pending':
                return 'badge bg-warning text-dark';
            case 'processing':
                return 'badge bg-info text-white';
            case 'completed':
                return 'badge bg-success text-white';
            case 'cancelled':
                return 'badge bg-danger text-white';
            default:
                return 'badge bg-secondary text-white';
        }
    }
}
