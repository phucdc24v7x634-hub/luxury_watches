<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use App\Middleware\Auth;

class OrderController extends Controller {
    public function checkout() {
        if (!Auth::check()) {
            $_SESSION['redirect_to'] = '/checkout';
            return $this->redirect('/login');
        }

        $cartItems = Cart::getCartItems();
        
        if (count($cartItems) === 0) {
            $_SESSION['errors'] = ['Giỏ hàng của bạn đang trống'];
            return $this->redirect('/cart');
        }

        foreach ($cartItems as $item) {
            $product = $item->product();
            if ($item->quantity > $product->stock) {
                $_SESSION['errors'] = ["Sản phẩm {$product->name} chỉ còn {$product->stock} sản phẩm trong kho"];
                return $this->redirect('/cart');
            }
        }

        $totalAmount = Cart::getTotalAmount();
        $user = Auth::user();

        echo $this->views->render('orders/checkout', [
            'title' => 'Thanh Toán - Luxury Watches',
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount,
            'user' => $user,
            'errors' => session_get_once('errors')
        ]);
    }

    public function placeOrder() {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }
        $this->validateCsrf();
        $user = Auth::user();
        $cartItems = Cart::getCartItems();
        foreach ($cartItems as $cartItem) {
        $product = $cartItem->product();
    if (!$product) {
        $_SESSION['errors'] = ['Sản phẩm không còn tồn tại'];
        return $this->redirect('/cart');
    }
    if ($cartItem->quantity > $product->stock) {
        $_SESSION['errors'] = [
            'Sản phẩm ' . $product->name .
            ' chỉ còn ' . $product->stock . ' sản phẩm trong kho'
        ];
        return $this->redirect('/cart');
    }
}
        if (count($cartItems) === 0) {
            $_SESSION['errors'] = ['Giỏ hàng của bạn đang trống'];
            return $this->redirect('/cart');
        }

        $shipping_address = $_POST['shipping_address'] ?? '';
        $billing_address = $_POST['billing_address'] ?? $shipping_address;
        $payment_method = $_POST['payment_method'] ?? 'cod';
        $notes = $_POST['notes'] ?? '';

        if (empty($shipping_address)) {
            $_SESSION['errors'] = ['Địa chỉ giao hàng là bắt buộc'];
            return $this->redirect('/checkout');
        }

      
        $order = new Order([
            'user_id' => $user->id,
            'order_number' => Order::generateOrderNumber(),
            'total_amount' => Cart::getTotalAmount(),
            'shipping_address' => $shipping_address,
            'billing_address' => $billing_address,
            'payment_method' => $payment_method,
            'notes' => $notes
        ]);
        $order->save();
        foreach ($cartItems as $cartItem) {
        $product = $cartItem->product();
        if ($product->stock < $cartItem->quantity) {
            $_SESSION['errors'] = [
                'Sản phẩm ' . $product->name . ' không đủ tồn kho'
            ];
            return $this->redirect('/cart');
        }

        $order->addItem($product->id, $cartItem->quantity, $product->price);

        $product->stock -= $cartItem->quantity;
        $product->save();
    }
        Cart::clearCart();

        $_SESSION['success'] = 'Đặt hàng thành công! Cảm ơn bạn đã mua sắm tại Luxury Watches.';
        $this->redirect('/orders/' . $order->id);
    }

    public function show($id) {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        $order = Order::find($id);
        $user = Auth::user();

        if (!$order || $order->user_id !== $user->id) {
            return $this->sendNotFound();
        }

        echo $this->views->render('orders/show', [
            'title' => 'Đơn Hàng #' . $order->order_number . ' - Luxury Watches',
            'order' => $order,
            'orderItems' => $order->items()
        ]);
    }

    public function history() {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        $user = Auth::user();
        $orders = $user->orders();

        echo $this->views->render('orders/history', [
            'title' => 'Lịch Sử Đơn Hàng - Luxury Watches',
            'orders' => $orders
        ]);
    }

   public function cancel($id) {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }

        $this->validateCsrf();

        $order = Order::find($id);
        $user = Auth::user();

        if (!$order || $order->user_id !== $user->id) {
            return $this->sendNotFound();
        }
        $cancellable_statuses = ['pending', 'confirmed', 'shipped'];  
        if (in_array($order->status, $cancellable_statuses)) {
            $order->status = 'cancelled';
            $order->save();
            foreach ($order->items() as $item) {
                $product = $item->product();
                $product->stock += $item->quantity;
                $product->save();
            }

            $_SESSION['success'] = 'Đã hủy đơn hàng thành công!';
        } else {
            $_SESSION['errors'] = ['Không thể hủy đơn hàng vì đơn hàng đã ' . 
                                   ($order->status === 'delivered' ? 'được giao' : 'bị hủy') . ' trước đó.'];
        }

        $this->redirect('/orders/history');
    }
     public function delete($id) {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }
        $this->validateCsrf();
        $order = Order::find($id);
        $user = Auth::user();

        if (!$order || $order->user_id !== $user->id) {
            return $this->sendNotFound();
        }
        if ($order->status === 'cancelled' || $order->status === 'delivered'){
            $order->deleteItems();$order->delete();$_SESSION['success'] = 'Đã xoá lịch sử đơn hàng thành công';}       
            else {$_SESSION['error'] = ['Chỉ có thể xóa các đơn hàng đã hủy hoặc đã giao khỏi lịch sử'];}
        $this->redirect('/orders/history'); 
    }
    protected function sendNotFound() {
        http_response_code(404);
        echo $this->views->render('errors/404', [
            'title' => 'Không Tìm Thấy Trang'
        ]);
    }
    public function buyNow()
{
    if (!Auth::check()) {
        $_SESSION['redirect_to'] = '/checkout-buy-now';
        return $this->redirect('/login');
    }

    $productId = $_POST['product_id'] ?? 0;
    $quantity = $_POST['quantity'] ?? 1;

    $product = Product::find($productId);

    if (!$product) {
        return $this->redirect('/products');
    }
    $quantity = (int)$quantity;
    if ($quantity < 1) {
        $_SESSION['errors'] = ['Số lượng không hợp lệ'];
        return $this->redirect('/products/' . $productId);
    }

    if ($quantity > $product->stock) {
        $_SESSION['errors'] = [
            'Số lượng sản phẩm trong kho không đủ. Chỉ còn ' . $product->stock . ' sản phẩm'
        ];
        return $this->redirect('/products/' . $productId);
    }
    $user = Auth::user();
    echo $this->views->render('orders/checkout_buy_now', [
        'title' => 'Thanh Toán - Luxury Watches',
        'product' => $product,
        'quantity' => $quantity,
        'totalAmount' => $product->price * $quantity,
        'user' => $user
    ]);
}
public function placeBuyNowOrder()
{
    if (!Auth::check()) {
        return $this->redirect('/login');
    }

    $this->validateCsrf();

    $user = Auth::user();

    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);
    $product = Product::find($productId);
    if (!$product) {
        return $this->redirect('/products');
    }
    if ($quantity <= 0) {
    $_SESSION['errors'] = ['Số lượng không hợp lệ'];
    return $this->redirect('/products/' . $productId);
    }
    if ($quantity > $product->stock) {
    $_SESSION['errors'] = ['Số lượng vượt quá tồn kho'];
    return $this->redirect('/products/' . $productId);
    }
    $shipping_address = $_POST['shipping_address'] ?? '';
    $billing_address = $_POST['billing_address'] ?? $shipping_address;
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $notes = $_POST['notes'] ?? '';

    $order = new Order([
        'user_id' => $user->id,
        'order_number' => Order::generateOrderNumber(),
        'total_amount' => $product->price * $quantity,
        'shipping_address' => $shipping_address,
        'billing_address' => $billing_address,
        'payment_method' => $payment_method,
        'notes' => $notes
    ]);

    $order->save();

    $order->addItem(
        $product->id,
        $quantity,
        $product->price
    );

    $product->stock -= $quantity;
    $product->save();

    $_SESSION['success'] = 'Đặt hàng thành công!';

    return $this->redirect('/orders/' . $order->id);
}
}