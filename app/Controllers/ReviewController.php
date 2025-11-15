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
        $rating = $_POST['rating'] ?? 0;
        $title = $_POST['title'] ?? '';
        $comment = $_POST['comment'] ?? '';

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

        if (empty($title)) {
            $errors['title'] = 'Tiêu đề đánh giá là bắt buộc';
        }

        if (empty($comment)) {
            $errors['comment'] = 'Nội dung đánh giá là bắt buộc';
        }
        $user = Auth::user();
        $hasPurchased = false;
        foreach ($user->orders() as $order) {
            if ($order->status === 'delivered') {
                foreach ($order->items() as $item) {
                    if ($item->product_id == $product_id) {
                        $hasPurchased = true;
                        break 2;
                    }
                }
            }
        }

        if (!$hasPurchased) {
            $errors[] = 'Bạn cần mua sản phẩm này trước khi đánh giá';
        }

        if (empty($errors)) {
            $review = new Review([
                'product_id' => $product_id,
                'user_id' => $user->id,
                'rating' => $rating,
                'title' => $title,
                'comment' => $comment,
                'status' => 'pending'
            ]);
            $review->save();

            $_SESSION['success'] = 'Cảm ơn bạn đã đánh giá! Đánh giá của bạn đang chờ phê duyệt.';
        } else {
            $_SESSION['errors'] = $errors;
        }

        $this->redirect('/products/' . $product_id);
    }
}