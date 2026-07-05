<?php
namespace App\Middleware;

use App\Models\User;

class Auth {

   public static function user() {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $user = User::find($_SESSION['user_id']);

    if (!$user) {
        self::logout(); 
        return null;
    }

    return $user;

    $user = User::find($_SESSION['user_id']);

    if (!$user) {
        self::logout();
        return null;
    }

    return $user;
}
    public static function role() {
        return self::user()->role ?? null;
    }

    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin() {
    return self::check() && self::role() === 'admin';
}

public static function isStaff() {
    return self::check() && self::role() === 'staff';
}

public static function isAdminOrStaff() {
    return self::check() &&
        in_array(self::role(), ['admin', 'staff']);
}

public static function canManageUsers() {
    return self::isAdmin();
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

    public static function attempt($username, $password) {
        $users = User::where('username', $username);
        $user = $users[0] ?? null;

        if ($user && password_verify($password, $user->password)) {
            self::login($user);
            return true;
        }

        return false;
    }
}