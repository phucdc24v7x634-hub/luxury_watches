<?php
namespace App\Middleware;

use App\Models\User;

class Auth {
    public static function user() {
        static $user = null;
        
        if ($user === null && isset($_SESSION['user_id'])) {
            $user = User::find($_SESSION['user_id']);
        }
        
        return $user;
    }

    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin() {
        return self::check() && self::user() && self::user()->role === 'admin';
    }

    public static function login($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_role'] = $user->role;
        $_SESSION['user_name'] = $user->username;
    }

    public static function logout() {
        session_destroy();
        session_start();
    }

    public static function attempt($email, $password) {
        $users = User::where('email', $email); 
        $user = $users[0] ?? null; 
        
        if ($user && password_verify($password, $user->password)) {
            self::login($user);
            return true;
        }
        
        return false;
    }
}
