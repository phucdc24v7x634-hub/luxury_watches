<?php
namespace App\Models;

class User extends Model {
    protected $table = 'users';
    protected $fillable = ['username', 'email', 'password', 'full_name', 'phone', 'address', 'role'];

    public function setPassword($password) {
        $this->attributes['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    public function orders() {
        return Order::where('user_id', $this->id);
    }

    public function reviews() {
        return Review::where('user_id', $this->id);
    }

    public function cartItems() {
        return Cart::where('user_id', $this->id);
    }
     public function displayName() {
        return $this->full_name ?: $this->username;
    }
}