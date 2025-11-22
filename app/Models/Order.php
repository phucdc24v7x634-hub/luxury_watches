<?php
namespace App\Models;

use PDO;
use App\Models\OrderItem; 

class Order extends Model {
    protected $table = 'orders';
    protected $fillable = ['user_id', 'order_number', 'total_amount', 'status', 'shipping_address', 'billing_address', 'payment_method', 'payment_status', 'notes'];

    public function user() {
        return User::find($this->user_id);
    }

    public function items() {
        return OrderItem::where('order_id', $this->id);
    }

    public static function generateOrderNumber() {
        return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
    }

    public function addItem($productId, $quantity, $unitPrice) {
        $item = new OrderItem([
            'order_id' => $this->id,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'subtotal' => $quantity * $unitPrice
        ]);
        return $item->save();
    }

    public function calculateTotal() {
        $total = 0;
        foreach ($this->items() as $item) {
            $total += $item->subtotal;
        }
        return $total;
    }
    
    public function save(array $options = []) {
        if ($this->status === 'delivered') {
            $this->payment_status = 'paid';
        } elseif ($this->status === 'cancelled') {
            $this->payment_status = 'failed';
        } else { 
            $this->payment_status = 'pending';
        }
        return parent::save($options);
    }
    public function deleteItems(): bool
    {
        $items = $this->items();
        $success = true;
        foreach($items as $item) {
            if (!$item->delete()) {
                 $success = false;
            }
        }
        return $success;
    }
    public function delete(array $options = []): bool
    {
        $this->deleteItems();
        return parent::delete($options);
    }
}