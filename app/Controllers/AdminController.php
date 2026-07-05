<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Middleware\Auth;

class AdminController extends Controller {
    public function __construct() {
        parent::__construct();
        if (!Auth::isAdminOrStaff()) {
    $this->redirect('/login');
}
    }
    public function dashboard() {
        $totalProducts = count(Product::all());
        $totalOrders = count(Order::all());
        $totalUsers = count(User::all());
        $recentOrders = array_slice(Order::all(), 0, 5);

        echo $this->views->render('admin/dashboard', [
            'title' => 'Admin Dashboard - Luxury Watches',
            'totalProducts' => $totalProducts,
            'totalOrders' => $totalOrders,
            'totalUsers' => $totalUsers,
            'recentOrders' => $recentOrders
        ]);
    }
    public function products() {
        $products = Product::all();
        $categories = Category::all();
        $brands = Brand::all();

        echo $this->views->render('admin/products', [
            'title' => 'Quản Lý Sản Phẩm - Luxury Watches',
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    public function createProduct() {
        $categories = Category::all();
        $brands = Brand::all();

        echo $this->views->render('admin/product_form', [
            'title' => 'Thêm Sản Phẩm - Luxury Watches',
            'categories' => $categories,
            'brands' => $brands,
            'product' => null
        ]);
    }
    public function editProduct($id) {
    $product = Product::find($id);
    $categories = Category::all();
    $brands = Brand::all();

    if (!$product) {
        $_SESSION['error'] = 'Không tìm thấy sản phẩm!';
        $this->redirect('/admin/products');
        return;
    }

    echo $this->views->render('admin/product_form', [
        'title' => 'Chỉnh Sửa Sản Phẩm - Luxury Watches',
        'product' => $product,
        'categories' => $categories,
        'brands' => $brands
         ]);
    }

   public function storeProduct() {
    $category_id = $_POST['category_id'] ?? '';
    $brand_id = $_POST['brand_id'] ?? '';
    $sku = trim($_POST['sku'] ?? '');
    $existSku = Product::where('sku', $sku);
    if (!empty($existSku)) {
        $_SESSION['error'] = 'Mã sản phẩm đã tồn tại!';
        $this->redirect('/admin/products/create');
        return;
    }
    $price = (float)($_POST['price'] ?? 0);
    $originalPrice = (float)($_POST['original_price'] ?? 0);
    if ($price <= 0) {
        $_SESSION['error'] = 'Giá bán phải lớn hơn 0!';
        $this->redirect('/admin/products/create');
        return;
    }

    if ($originalPrice <= 0) {
        $_SESSION['error'] = 'Giá gốc phải lớn hơn 0!';
        $this->redirect('/admin/products/create');
        return;
    }

    if ($originalPrice < $price) {
        $_SESSION['error'] = 'Giá gốc không được thấp hơn giá bán!';
        $this->redirect('/admin/products/create');
        return;
    }
    $data = [
        'name' => $_POST['name'] ?? '',
        'description' => $_POST['description'] ?? '',
        'price' => $price,
        'original_price' => $originalPrice,
        'category_id' => $category_id,
        'brand_id' => $brand_id,
        'sku' => $sku,
        'stock' => $_POST['stock'] ?? 0,
        'status' => $_POST['status'] ?? 'active',
        'featured' => isset($_POST['featured']) ? 1 : 0
    ];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $_FILES['image']['name']);
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
            $data['image'] = 'uploads/' . $fileName;
        } else {
            $_SESSION['error'] = 'Lỗi upload ảnh! Không thể di chuyển file.';
            $this->redirect('/admin/products/create');
            return;
        }
    } else {
        $data['image'] = 'images/default-watch.jpg';
    }

    $product = new Product($data);
    $product->save();

    $_SESSION['success'] = 'Thêm sản phẩm thành công!';
    $this->redirect('/admin/products');
}
public function showOrder($id) {
    $order = Order::find($id);
    
    if (!$order) {
        $_SESSION['error'] = 'Không tìm thấy đơn hàng!';
        $this->redirect('/admin/orders');
        return;
    }
    $orderItems = $order->items();
    $user = $order->user();

    echo $this->views->render('admin/order_detail', [
        'title' => 'Chi tiết đơn hàng #' . $order->order_number . ' - Luxury Watches',
        'order' => $order,
        'orderItems' => $orderItems,
        'user' => $user
    ]);
}
public function updateProduct($id) {
    $product = Product::find($id);
    
    if (!$product) {
        $this->redirect('/admin/products');
    }
    $product->name = $_POST['name'] ?? $product->name;
    $product->description = $_POST['description'] ?? $product->description;
    $price = (float)($_POST['price'] ?? 0);
    $originalPrice = (float)($_POST['original_price'] ?? 0);
    if ($price <= 0) {
        $_SESSION['error'] = 'Giá bán phải lớn hơn 0!';
        $this->redirect('/admin/products/edit/' . $id);
        return;
    }
    if ($originalPrice <= 0) {
        $_SESSION['error'] = 'Giá gốc phải lớn hơn 0!';
        $this->redirect('/admin/products/edit/' . $id);
        return;
    }
    if ($originalPrice < $price) {
        $_SESSION['error'] = 'Giá gốc không được thấp hơn giá bán!';
        $this->redirect('/admin/products/edit/' . $id);
        return;
    }
    $product->price = $price;
    $product->original_price = $originalPrice;
    $product->category_id = $_POST['category_id'] ?? $product->category_id;
    $product->brand_id = $_POST['brand_id'] ?? $product->brand_id;
    $sku = trim($_POST['sku'] ?? '');
    $existSku = Product::where('sku', $sku);
    foreach ($existSku as $item) {
        if ($item->id != $id) {
            $_SESSION['error'] = 'Mã sản phẩm đã tồn tại!';
            $this->redirect('/admin/products/edit/' . $id);
            return;
        }
    }
    $product->sku = $sku;
    $product->stock = $_POST['stock'] ?? $product->stock;
    $product->status = $_POST['status'] ?? $product->status;
    $product->featured = isset($_POST['featured']) ? 1 : 0;
   if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $uploadDir = __DIR__ . '/../../public/uploads/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $_FILES['image']['name']);
    $filePath = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
        if ($product->image && $product->image !== 'images/default-watch.jpg') {
            $oldImagePath = __DIR__ . '/../../public/' . $product->image;
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        $product->image = 'uploads/' . $fileName;
       }
    }

    $product->save();

    $_SESSION['success'] = 'Cập nhật sản phẩm thành công!';
    $this->redirect('/admin/products');
}
  public function deleteProduct($id) {
    $product = Product::find($id);
    
    if ($product) {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("DELETE FROM cart WHERE product_id = ?");
        $stmt->execute([$id]);
        $product->delete();

        $_SESSION['success'] = 'Xóa sản phẩm thành công!';
    } else {
        $_SESSION['error'] = 'Không tìm thấy sản phẩm để xóa!';
    }

    $this->redirect('/admin/products');
}


    public function orders() {
        $orders = Order::all();

        echo $this->views->render('admin/orders', [
            'title' => 'Quản Lý Đơn Hàng - Luxury Watches',
            'orders' => $orders
        ]);
    }
    public function updateOrderStatus($id)
{
    $order = Order::find($id);
    $returnUrl = $_SERVER['HTTP_REFERER'] ?? '/admin/orders';
    if (!$order || !isset($_POST['status'])) {
        $_SESSION['error'] = 'Không tìm thấy đơn hàng!';
        return $this->redirect($returnUrl);
    }

    $oldStatus = $order->status;
    $newStatus = $_POST['status'];
    if ($oldStatus === $newStatus) {
        return $this->redirect($returnUrl);
    }

    if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {

        foreach ($order->items() as $item) {
            $product = $item->product();

            if ($product) {
                $product->stock += $item->quantity;
                $product->save();
            }
        }
    }
    if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {

        foreach ($order->items() as $item) {
            $product = $item->product();

            if (!$product) {
                $_SESSION['error'] = 'Sản phẩm không còn tồn tại!';
                return $this->redirect($returnUrl);
            }

            if ($product->stock < $item->quantity) {
                $_SESSION['error'] =
                    'Không đủ tồn kho để khôi phục đơn hàng #' .
                    $order->order_number;

                return $this->redirect($returnUrl);
            }
        }
        foreach ($order->items() as $item) {
            $product = $item->product();

            $product->stock -= $item->quantity;
            $product->save();
        }
    }

    $order->status = $newStatus;
    $order->save();

    $_SESSION['success'] = 'Cập nhật trạng thái đơn hàng thành công!';
    return $this->redirect($returnUrl);
}
    public function deleteOrder($id) {
    $order = Order::find($id);
    $returnUrl = $_SERVER['HTTP_REFERER'] ?? '/admin/orders';
    if (!$order) {
        $_SESSION['error'] = 'Không tìm thấy đơn hàng!';
        return $this->redirect($returnUrl);
    }
    if (!in_array($order->status, ['delivered', 'cancelled'])) {
        $_SESSION['error'] = 'Chỉ được xóa đơn hàng đã giao hoặc đã hủy!';
        return $this->redirect($returnUrl);
    }
    $order->delete();
    $_SESSION['success'] = 'Xóa đơn hàng thành công!';
    $this->redirect($returnUrl);
}
    public function users() {
    if (Auth::role() != 'admin') {
    $_SESSION['error'] = 'Bạn không có quyền truy cập chức năng này!';
    $this->redirect('/admin');
    return;
}
    $users = User::all();
    echo $this->views->render('admin/users', [
        'title' => 'Quản Lý Người Dùng - Luxury Watches',
        'users' => $users
    ]);
}

    public function updateUserRole($id)
{
    if (Auth::role() != 'admin') {
    $_SESSION['error'] = 'Bạn không có quyền truy cập chức năng này!';
    $this->redirect('/admin');
    return;
}
    $user = User::find($id);
    $returnUrl = $_SERVER['HTTP_REFERER'] ?? '/admin/users';
    if (!$user || !isset($_POST['role'])) {
        $this->redirect('/admin/users');
        return;
    }
    if ($user->id == $_SESSION['user_id']) {
    $_SESSION['error'] = 'Admin không thể thay đổi quyền của chính mình!';
    $this->redirect($returnUrl);
    return;
}
    if ($_POST['role'] == 'admin' && $user->role != 'admin') {
    $_SESSION['error'] = 'Hệ thống chỉ cho phép tồn tại 01 Admin. Không thể cấp thêm quyền Admin!';
    $this->redirect($returnUrl);
    return;
}
    $user->role = $_POST['role'];
    $user->save();

    $_SESSION['success'] = 'Cập nhật quyền thành công!';
    $this->redirect($returnUrl);
}
    public function deleteUser($id)
{
    if (Auth::role() != 'admin') {
        $_SESSION['error'] = 'Bạn không có quyền truy cập chức năng này!';
        $this->redirect('/admin');
        return;
    }
    $user = User::find($id);
    $returnUrl = $_SERVER['HTTP_REFERER'] ?? '/admin/users';
    if (!$user) {
    $_SESSION['error'] = 'Không tìm thấy người dùng!';
    $this->redirect($returnUrl);
    return;
}
    if ($user->role == 'admin') {
    $_SESSION['error'] = 'Không thể xóa tài khoản Admin!';
    $this->redirect($returnUrl);
    return;
}
    if ($user && $user->id != $_SESSION['user_id']) {
        $user->delete();
        $_SESSION['success'] = 'Xóa người dùng thành công!';
    } 
    $this->redirect($returnUrl);
}
    public function showUser($id) {
    if (Auth::role() != 'admin') {
    $_SESSION['error'] = 'Bạn không có quyền truy cập chức năng này!';
    $this->redirect('/admin');
    return;
}
    $user = User::find($id);
    if (!$user) {
        $_SESSION['error'] = 'Không tìm thấy người dùng!';
        $this->redirect('/admin/users');
        return;
    }
    $orders = $user->orders();
    $totalOrders = count($orders);
    $totalSpent = 0;
    foreach ($orders as $order) {
        if ($order->status === 'delivered') {
            $totalSpent += $order->total_amount;
        }
    }

    echo $this->views->render('admin/user_detail', [
        'title' => 'Chi tiết người dùng - ' . $user->username . ' - Luxury Watches',
        'user' => $user,
        'orders' => $orders,
        'totalOrders' => $totalOrders,
        'totalSpent' => $totalSpent
    ]);
}
}