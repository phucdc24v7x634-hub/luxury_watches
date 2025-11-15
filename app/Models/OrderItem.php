<?php
namespace App\Models;

class OrderItem extends Model {
    protected $table = 'order_items';
    protected $fillable = ['order_id', 'product_id', 'quantity', 'unit_price', 'subtotal'];

    public function product() {
        return Product::find($this->product_id);
    }

    public function order() {
        return Order::find($this->order_id);
    }
}