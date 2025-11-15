<?php
namespace App\Models;

class Review extends Model {
    protected $table = 'reviews';
    protected $fillable = ['product_id', 'user_id', 'rating', 'title', 'comment', 'status'];

    public function product() {
        return Product::find($this->product_id);
    }

    public function user() {
        return User::find($this->user_id);
    }

    public function isApproved() {
        return $this->status === 'approved';
    }
}