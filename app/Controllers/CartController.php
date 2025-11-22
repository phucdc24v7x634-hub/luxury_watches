<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Middleware\Auth;

class CartController extends Controller {
    public function index() {
        if (!Auth::check()) {
            $_SESSION['errors'] = ['Bạn phải đăng nhập để xem giỏ hàng'];
            $this->redirect('/login');
            return;
        }

        $cartItems = Cart::getCartItems();
        $totalAmount = Cart::getTotalAmount();

        error_log("Cart Items Count: " . count($cartItems));
        error_log("Total Amount: " . $totalAmount);

        echo $this->views->render('cart/index', [
            'title' => 'Giỏ Hàng - Luxury Watches',
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount,
            'errors' => session_get_once('errors')
        ]);
    }

    public function add() {
        $this->validateCsrf();

        if (!Auth::check()) {
            $_SESSION['errors'] = ['Bạn phải đăng nhập để thêm sản phẩm vào giỏ hàng'];
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
            return;
        }

        $product_id = $_POST['product_id'] ?? null;
        $quantity = intval($_POST['quantity'] ?? 1);

        error_log("Adding to cart - Product ID: " . $product_id . ", Quantity: " . $quantity);

        if (!$product_id) {
            $_SESSION['errors'] = ['Sản phẩm không tồn tại'];
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
            return;
        }

        $product = Product::find($product_id);
        if (!$product) {
            $_SESSION['errors'] = ['Sản phẩm không tồn tại'];
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
            return;
        }

        if ($quantity > $product->stock) {
            $_SESSION['errors'] = ['Số lượng sản phẩm trong kho không đủ. Chỉ còn ' . $product->stock . ' sản phẩm'];
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
            return;
        }

        $result = Cart::addItem($product_id, $quantity);
        
        if ($result) {
            $_SESSION['success'] = 'Đã thêm ' . $product->name . ' vào giỏ hàng!';
        } else {
            $_SESSION['errors'] = ['Có lỗi xảy ra khi thêm vào giỏ hàng'];
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }

    public function update($cartId = null) {
        $this->validateCsrf();

        if (!Auth::check()) {
            $_SESSION['errors'] = ['Bạn phải đăng nhập để cập nhật giỏ hàng'];
            $this->redirect('/cart');
            return;
        }

        if ($cartId) {
            $cart_id = $cartId;
        } else {
            $cart_id = $_POST['cart_id'] ?? null;
        }
        
        $action = $_POST['action'] ?? '';

        error_log("Updating cart - Cart ID: " . $cart_id . ", Action: " . $action);

        if (!$cart_id) {
            $_SESSION['errors'] = ['Mục giỏ hàng không tồn tại'];
            $this->redirect('/cart');
            return;
        }

        $cartItem = Cart::getItemById($cart_id);
        if (!$cartItem) {
            $_SESSION['errors'] = ['Mục giỏ hàng không tồn tại'];
            $this->redirect('/cart');
            return;
        }

        $current_quantity = $cartItem->quantity;
        $quantity = $current_quantity;
        
        if ($action === 'increase') {
            $quantity = $current_quantity + 1;
        } else if ($action === 'decrease') {
            $quantity = $current_quantity - 1;
        }

        if ($quantity < 1) {
            $_SESSION['errors'] = ['Số lượng phải lớn hơn 0'];
            $this->redirect('/cart');
            return;
        }

        $product = Product::find($cartItem->product_id);
        if (!$product) {
            $_SESSION['errors'] = ['Sản phẩm không tồn tại'];
            $this->redirect('/cart');
            return;
        }

        if ($quantity > $product->stock) {
            $_SESSION['errors'] = ['Số lượng sản phẩm trong kho không đủ. Chỉ còn ' . $product->stock . ' sản phẩm'];
            $this->redirect('/cart');
            return;
        }

        $result = Cart::updateItem($cart_id, $quantity);
        
        if ($result) {
            $_SESSION['success'] = 'Đã cập nhật giỏ hàng thành công!';
        } else {
            $_SESSION['errors'] = ['Có lỗi xảy ra khi cập nhật giỏ hàng'];
        }

        $this->redirect('/cart');
    }

    public function remove($cartId = null) {
        if (!Auth::check()) {
            $_SESSION['errors'] = ['Bạn phải đăng nhập để xóa sản phẩm khỏi giỏ hàng'];
            $this->redirect('/cart');
            return;
        }

        if ($cartId) {
            $cart_id = $cartId;
        } else {
            $cart_id = $_POST['cart_id'] ?? null;
        }

        error_log("Removing from cart - Cart ID: " . $cart_id);

        if (!$cart_id) {
            $_SESSION['errors'] = ['Mục giỏ hàng không tồn tại'];
            $this->redirect('/cart');
            return; 
        }

        $result = Cart::removeItem($cart_id);
        
        if ($result) {
            $_SESSION['success'] = 'Đã xóa sản phẩm khỏi giỏ hàng!';
        } else {
            $_SESSION['errors'] = ['Có lỗi xảy ra khi xóa sản phẩm khỏi giỏ hàng'];
        }

        $this->redirect('/cart');
    }

    public function clear() {
        $this->validateCsrf();

        if (!Auth::check()) {
            $_SESSION['errors'] = ['Bạn phải đăng nhập để xóa giỏ hàng'];
            $this->redirect('/cart');
            return;
        }

        error_log("Clearing cart");

        $result = Cart::clearCart();
        
        if ($result) {
            $_SESSION['success'] = 'Đã xóa toàn bộ giỏ hàng!';
        } else {
            $_SESSION['errors'] = ['Có lỗi xảy ra khi xóa giỏ hàng'];
        }

        $this->redirect('/cart');
    }

    public function getCartCount() {
        if (!Auth::check()) {
            echo json_encode(['count' => 0]);
            return;
        }

        $cartCount = Cart::getCartItemsCount();
        echo json_encode(['count' => $cartCount]);
    }

    public function getCartSummary() {
        if (!Auth::check()) {
            echo json_encode([
                'items' => [],
                'totalAmount' => 0,
                'itemsCount' => 0
            ]);
            return;
        }

        $cartItems = Cart::getCartItems();
        $totalAmount = Cart::getTotalAmount();
        
        echo json_encode([
            'items' => $cartItems,
            'totalAmount' => $totalAmount,
            'itemsCount' => count($cartItems)
        ]);
    }

    protected function validateCsrf() {
        $csrf_token = $_POST['csrf_token'] ?? '';
        
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrf_token)) {
            $_SESSION['errors'] = ['Token bảo mật không hợp lệ'];
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
            exit;
        }
    }

    protected function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
}