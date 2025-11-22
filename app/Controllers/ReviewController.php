<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Review;
use App\Models\Product;
use App\Middleware\Auth;

class ReviewController extends Controller {
    public function store() {
        if (!Auth::check()) {
            return $this->redirect('/login');
        }
        $this->validateCsrf();
        $product_id = $_POST['product_id'] ?? null;
        $order_id = $_POST['order_id'] ?? null; 
        $rating = $_POST['rating'] ?? 0;
        $title = $_POST['title'] ?? 'Đánh giá từ khách hàng đã mua sản phẩm';
        $comment = $_POST['comment'] ?? '';
        
        if ($order_id) {
            $order = \App\Models\Order::find($order_id);
            if (!$order) {
                $_SESSION['errors'] = ['Đơn hàng không tồn tại'];
                $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
                return;
            }
            if ($order->status !== 'delivered') {
                $_SESSION['errors'] = ['Chỉ có thể đánh giá sản phẩm khi đơn hàng đã được giao'];
                $this->redirect('/orders/' . $order_id);
                return;
            }
            $user = Auth::user();
            if ($order->user_id !== $user->id) {
                $_SESSION['errors'] = ['Bạn không có quyền đánh giá đơn hàng này'];
                $this->redirect('/orders/' . $order_id);
                return;
            }
        }
        
        $product = Product::find($product_id);
        if (!$product) {
            $_SESSION['errors'] = ['Sản phẩm không tồn tại'];
            $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
            return;
        }

        $errors = [];

        if ($rating < 1 || $rating > 5) {
            $errors['rating'] = 'Vui lòng chọn đánh giá từ 1 đến 5 sao';
        }

        if (empty($comment)) {
            $errors['comment'] = 'Nội dung đánh giá là bắt buộc';
        }
        
        $user = Auth::user();

        if (empty($errors)) {
            $review = new Review([
                'product_id' => $product_id,
                'user_id' => $user->id,
                'rating' => $rating,
                'title' => $title,
                'comment' => $comment,
                // XÓA DÒNG NÀY: 'status' => 'pending',
            ]);
            $review->save();

            $_SESSION['success'] = 'Cảm ơn bạn đã đánh giá sản phẩm!';
        } else {
            $_SESSION['errors'] = $errors;
        }

        if ($order_id) {
            $this->redirect('/orders/' . $order_id);
        } else {
            $this->redirect('/products/' . $product_id);
        }
    }

    public function delete($id) {
        if (!\App\Middleware\Auth::check()) {
            return $this->redirect('/login');
        }
        $this->validateCsrf();
        $review = \App\Models\Review::find($id);
        $user = \App\Middleware\Auth::user();
        if (!$review) {
            return $this->sendNotFound();
        }
        if ($review->user_id !== $user->id) {
            $_SESSION['errors'] = ['Bạn không có quyền xóa đánh giá này.'];
            return $this->redirect($_SERVER['HTTP_REFERER'] ?? '/');
        }
        $product_id = $review->product_id;
        $review->delete(); 
        $_SESSION['success'] = 'Đánh giá đã được xóa thành công.';
        $this->redirect('/products/' . $product_id);
    }
}