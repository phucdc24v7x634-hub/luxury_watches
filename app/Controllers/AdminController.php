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
        
        if (!Auth::isAdmin()) {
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
    if ($category_id === '') {
        $_SESSION['error_category'] = 'Vui lòng chọn danh mục sản phẩm!';
        $categories = Category::all();
        $brands = Brand::all();
        echo $this->views->render('admin/product_form', [
            'title' => 'Thêm Sản Phẩm - Luxury Watches',
            'product' => null,
            'categories' => $categories,
            'brands' => $brands
        ]);
        return;
    }
        $brand_id = $_POST['brand_id'] ?? '';
    if ($brand_id === '') {
        $_SESSION['error_brand'] = 'Vui lòng chọn thương hiệu sản phẩm!';
        $categories = Category::all();
        $brands = Brand::all();
        echo $this->views->render('admin/product_form', [
            'title' => 'Thêm Sản Phẩm - Luxury Watches',
            'product' => null,
            'categories' => $categories,
            'brands' => $brands
        ]);
        return;
    }
    $data = [
        'name' => $_POST['name'] ?? '',
        'description' => $_POST['description'] ?? '',
        'price' => $_POST['price'] ?? 0,
        'original_price' => $_POST['original_price'] ?? 0,
        'category_id' => $_POST['category_id'] ?? null,
        'brand_id' => $_POST['brand_id'] ?? null,
        'sku' => $_POST['sku'] ?? '',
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
        $_SESSION['debug'] = [
            'upload_dir' => $uploadDir,
            'file_path' => $filePath,
            'file_exists' => file_exists($uploadDir),
            'is_writable' => is_writable($uploadDir),
            'file_size' => $_FILES['image']['size'],
            'file_error' => $_FILES['image']['error']
        ];
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
            $data['image'] = 'uploads/' . $fileName;
            unset($_SESSION['debug']); 
        } else {
            $_SESSION['error'] = 'Lỗi upload ảnh! Không thể di chuyển file.';
            $this->redirect('/admin/products/create');
            return;
        }
    } else {
        $data['image'] = 'images/default-watch.jpg';
        if (isset($_FILES['image'])) {
            $_SESSION['debug'] = 'Upload error: ' . $_FILES['image']['error'];
        }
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
    $category_id = $_POST['category_id'] ?? '';
    if ($category_id === '') {
        $_SESSION['error_category'] = 'Vui lòng chọn danh mục sản phẩm!';
        $categories = Category::all();
        $brands = Brand::all();
        echo $this->views->render('admin/product_form', [
            'title' => 'Chỉnh Sửa Sản Phẩm - Luxury Watches',
            'product' => $product,
            'categories' => $categories,
            'brands' => $brands
        ]);
        return;
    }
     $brand_id = $_POST['brand_id'] ?? '';
    if ($brand_id === '') {
        $_SESSION['error_brand'] = 'Vui lòng chọn thương hiệu sản phẩm!';
        $categories = Category::all();
        $brands = Brand::all();
        echo $this->views->render('admin/product_form', [
            'title' => 'Chỉnh Sửa Sản Phẩm - Luxury Watches',
            'product' => $product,
            'categories' => $categories,
            'brands' => $brands
        ]);
        return;
    }
    $product->name = $_POST['name'] ?? $product->name;
    $product->description = $_POST['description'] ?? $product->description;
    $product->price = $_POST['price'] ?? $product->price;
    $product->original_price = $_POST['original_price'] ?? $product->original_price;
    $product->category_id = $_POST['category_id'] ?? $product->category_id;
    $product->brand_id = $_POST['brand_id'] ?? $product->brand_id;
    $product->sku = $_POST['sku'] ?? $product->sku;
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

    public function updateOrderStatus($id) {
        $order = Order::find($id);
        
        if ($order && isset($_POST['status'])) {
            $order->status = $_POST['status'];
            $order->save();
            $_SESSION['success'] = 'Cập nhật trạng thái đơn hàng thành công!';
        }

        $this->redirect('/admin/orders');
    }

    public function deleteOrder($id) {
        $order = Order::find($id);
        
        if ($order) {
            $order->delete();
            $_SESSION['success'] = 'Xóa đơn hàng thành công!';
        }

        $this->redirect('/admin/orders');
    }
    public function users() {
        $users = User::all();

        echo $this->views->render('admin/users', [
            'title' => 'Quản Lý Người Dùng - Luxury Watches',
            'users' => $users
        ]);
    }

    public function updateUserRole($id) {
        $user = User::find($id);
        
        if ($user && isset($_POST['role'])) {
            $user->role = $_POST['role'];
            $user->save();
            $_SESSION['success'] = 'Cập nhật vai trò thành công!';
        }

        $this->redirect('/admin/users');
    }

    public function deleteUser($id) {
        $user = User::find($id);
        
        if ($user && $user->id != $_SESSION['user_id']) { 
            $user->delete();
            $_SESSION['success'] = 'Xóa người dùng thành công!';
        } else {
            $_SESSION['error'] = 'Không thể xóa tài khoản của chính mình!';
        }

        $this->redirect('/admin/users');
    }
    public function showUser($id) {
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