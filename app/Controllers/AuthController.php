<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Middleware\Auth;

class AuthController extends Controller {
    public function showLogin() {
        if (Auth::check()) {
            return $this->redirect('/');
        }

        echo $this->views->render('auth/login', [
            'title' => 'Đăng Nhập - Luxury Watches',
            'errors' => session_get_once('errors'),
            'old' => $_SESSION['old'] ?? []
        ]);
    }

    public function login() {
        $this->validateCsrf();

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $errors = [];
        if (empty($username)) {
            $errors['username'] = 'Tên đăng nhập là bắt buộc';
        }

        if (empty($password)) {
            $errors['password'] = 'Mật khẩu là bắt buộc';
        }

        if (empty($errors)) {
            if (Auth::attempt($username, $password)) {
                 $_SESSION['success'] = 'Đăng nhập thành công!';
                $this->redirect('/');
                return;
            } else {
                $errors['username'] = 'Tên đăng nhập hoặc mật khẩu không đúng';
            }
        }

        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = ['username' => $username];
        $this->redirect('/login');
    }

    public function showRegister() {
        if (Auth::check()) {
            return $this->redirect('/');
        }

        echo $this->views->render('auth/register', [
            'title' => 'Đăng Ký - Luxury Watches',
            'errors' => session_get_once('errors'),
            'old' => $_SESSION['old'] ?? []
        ]);
    }
    public function register() {
    $this->validateCsrf();

    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $errors = [];
    if (empty($username)) {
        $errors['username'] = 'Tên đăng nhập là bắt buộc';
    } elseif (strlen($username) < 3) {
        $errors['username'] = 'Tên đăng nhập phải có ít nhất 3 ký tự';
    } else {
        $existingUsername = User::where('username', $username);
        if (!empty($existingUsername)) {
            $errors['username'] = 'Tên đăng nhập đã được sử dụng';
        }
    }
    if (empty($email)) {
        $errors['email'] = 'Email là bắt buộc';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không hợp lệ';
    } else {
        $existingEmail = User::where('email', $email);
        if (!empty($existingEmail)) {
            $errors['email'] = 'Email đã được sử dụng';
        }
    }
    if (empty($password)) {
        $errors['password'] = 'Mật khẩu là bắt buộc';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Mật khẩu phải có ít nhất 6 ký tự';
    }

    if ($password !== $password_confirm) {
        $errors['password_confirm'] = 'Mật khẩu xác nhận không khớp';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = [
            'username' => $username,
            'email' => $email,
            'full_name' => $full_name
        ];
        $this->redirect('/register');
        return;
    }

    $user = new User([
        'username' => $username,
        'email' => $email,
        'full_name' => $full_name,
        'role' => 'customer'
    ]);

    $user->setPassword($password);
    if (!$user->save()) {
        $_SESSION['errors'] = [
            'email' => 'Tài khoản đã tồn tại (username hoặc email)'
        ];
        $this->redirect('/register');
        return;
    }
    Auth::login($user);
    $_SESSION['success'] = 'Đăng ký thành công! Chào mừng đến với Luxury Watches.';
    $this->redirect('/');
}
    public function logout() {
        Auth::logout();
        $_SESSION['success'] = 'Đăng xuất thành công!';
        $this->redirect('/');
    }
    public function profile() {
    if (!Auth::check()) {
        return $this->redirect('/login');
    }
    $user = Auth::user();
    if (!$user) {
        Auth::logout();
        return $this->redirect('/login');
    }
    $orders = $user->orders();
    echo $this->views->render('auth/profile', [
        'title' => 'Hồ Sơ Cá Nhân - Luxury Watches',
        'user' => $user,
        'orders' => $orders,
        'success' => session_get_once('success'),
        'errors' => session_get_once('errors')
    ]);
}
  public function updateProfile() {
    if (!Auth::check()) {
        return $this->redirect('/login');
    }
    $this->validateCsrf();

    $user = Auth::user();
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $errors = [];
    $changed = false;
    if ($full_name !== $user->full_name) {
        $user->full_name = $full_name;
        $changed = true;
    }
    if ($phone !== $user->phone) {
        $user->phone = $phone;
        $changed = true;
    }
    if ($address !== $user->address) {
        $user->address = $address;
        $changed = true;
    }
    if (!$changed) {
        $_SESSION['errors'] = 'Không có thông tin nào được cập nhật.';
        return $this->redirect('/profile');
    }
    $user->save();
    $_SESSION['success'] = 'Cập nhật thông tin thành công!';
    $this->redirect('/profile');
}
}