<?php
namespace App\Models;

class Cart extends Model {
    protected $table = 'cart';
    protected $fillable = ['user_id', 'session_id', 'product_id', 'quantity'];

    public function product() {
        return Product::find($this->product_id);
    }

    public static function getCartId() {
        return \App\Middleware\Auth::check() ? \App\Middleware\Auth::user()->id : session_id();
    }

    public static function getCartItems() {
        $cartId = self::getCartId();
        $column = \App\Middleware\Auth::check() ? 'user_id' : 'session_id';
        
        $stmt = self::getConnection()->prepare("SELECT * FROM cart WHERE {$column} = ?");
        $stmt->execute([$cartId]);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    public static function addItem($productId, $quantity = 1)
{
    $cartId = self::getCartId();
    $column = \App\Middleware\Auth::check() ? 'user_id' : 'session_id';

    $product = Product::find($productId);

    if (!$product) {
        return false;
    }

    $existing = self::findExistingItem($cartId, $column, $productId);

    if ($existing) {

        $newQuantity = $existing->quantity + $quantity;

        if ($newQuantity > $product->stock) {
            return false;
        }

        $existing->quantity = $newQuantity;
        return $existing->save();
    }

    if ($quantity > $product->stock) {
        return false;
    }

    $cartItem = new Cart([
        $column => $cartId,
        'product_id' => $productId,
        'quantity' => $quantity
    ]);

    return $cartItem->save();
}
    private static function findExistingItem($cartId, $column, $productId) {
        $stmt = self::getConnection()->prepare("
            SELECT * FROM cart 
            WHERE {$column} = ? AND product_id = ?
        ");
        $stmt->execute([$cartId, $productId]);
        $result = $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
        return $result[0] ?? null;
    }

    public static function getItemById($cartId) {
        $stmt = self::getConnection()->prepare("SELECT * FROM cart WHERE id = ? LIMIT 1");
        $stmt->execute([$cartId]);
        $stmt->setFetchMode(\PDO::FETCH_CLASS, self::class);
        return $stmt->fetch() ?: null;
    }


    public static function updateItem($cartId, $quantity) {
        $db = self::getConnection();
        
        if ($quantity < 1) {
            return false;
        }
        
        try {
            $stmt = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $success = $stmt->execute([$quantity, $cartId]);
            
            if (!$success) {
             
                $errorInfo = $stmt->errorInfo();
                return false;
            }

            $rowCount = $stmt->rowCount();         
            if ($rowCount === 0) {
            }

            return true; 

        } catch (\PDOException $e) {
            return false;
        }
    }


    public static function removeItem($cartId) {
        $item = self::getItemById($cartId);
        if ($item) {
            $db = self::getConnection();
            $stmt = $db->prepare("DELETE FROM cart WHERE id = ?");
            return $stmt->execute([$cartId]);
        }
        return false;
    }
    public static function getTotalAmount() {
        $items = self::getCartItems();
        $total = 0;
        foreach ($items as $item) {
            $product = $item->product();
            if ($product) {
                $total += $item->quantity * $product->price;
            }
        }
        return $total;
    }

    public static function clearCart() {
        $cartId = self::getCartId();
        $column = \App\Middleware\Auth::check() ? 'user_id' : 'session_id';
        
        $stmt = self::getConnection()->prepare("DELETE FROM cart WHERE {$column} = ?");
        return $stmt->execute([$cartId]);
    }

    public static function getCartItemsCount() {
        $items = self::getCartItems(); 
        $count = 0;
        foreach ($items as $item) {
            $count += $item->quantity;
        }
        return $count;
    }
}