<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Review;

class ProductController extends Controller {
    public function index() {
        $category = $_GET['category'] ?? null;
        $brand_id = $_GET['brand'] ?? null;
        $search = $_GET['search'] ?? null;
        $sort = $_GET['sort'] ?? 'newest';
        $selectedCategory = '';
        $query = "SELECT * FROM products WHERE status = 'active'";
        $params = [];
       if ($category) {
    if (is_numeric($category)) {
        $query .= " AND category_id = ?";
        $params[] = $category;
        $selectedCategory = $category;
    } else {
        $map = [
            'men' => 1,
            'couple' => 2,
            'women' => 3
        ];

        if (isset($map[$category])) {
            $query .= " AND category_id = ?";
            $params[] = $map[$category];
            $selectedCategory = $map[$category];
        }
    }
}
        if ($brand_id) {
            $query .= " AND brand_id = ?";
            $params[] = $brand_id;
        }

        if ($search) {
            $query .= " AND (name LIKE ? OR description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        switch ($sort) {
            case 'price_low':
                $query .= " ORDER BY price ASC";
                break;
            case 'price_high':
                $query .= " ORDER BY price DESC";
                break;
            case 'name':
                $query .= " ORDER BY name ASC";
                break;
            default:
                $query .= " ORDER BY created_at DESC";
        }

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $products = $stmt->fetchAll(\PDO::FETCH_CLASS, Product::class);

        $categories = Category::all();
        $brands = Brand::all();

        echo $this->views->render('products/index', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'selectedCategory' => $selectedCategory,
            'selectedBrand' => $brand_id,
            'searchTerm' => $search,
            'sortBy' => $sort,
            'title' => 'Sản Phẩm - Luxury Watches'
        ]);
    }

    public function show($id) {
        $product = Product::find($id);
        
        if (!$product || $product->status !== 'active') {
            return $this->sendNotFound();
        }
        
        $stmt = $this->db->prepare("
            SELECT * FROM products
            WHERE category_id = ? AND id != ? AND status = 'active'
            ORDER BY created_at DESC
            LIMIT 4
        ");
        $stmt->execute([$product->category_id, $product->id]);
        $relatedProducts = $stmt->fetchAll(\PDO::FETCH_CLASS, Product::class);
        $stmt = $this->db->prepare("
            SELECT * FROM reviews
            WHERE product_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$product->id]);
        $reviews = $stmt->fetchAll(\PDO::FETCH_CLASS, Review::class);
        
        echo $this->views->render('products/show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'reviews' => $reviews,
            'title' => $product->name . ' - Luxury Watches'
        ]);
    }

    public function search() {
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            return $this->redirect('/products');
        }

        $stmt = $this->db->prepare("
            SELECT * FROM products 
            WHERE status = 'active' 
            AND (name LIKE ? OR description LIKE ? OR sku LIKE ?)
            ORDER BY created_at DESC
        ");
        $stmt->execute(["%$query%", "%$query%", "%$query%"]);
        $products = $stmt->fetchAll(\PDO::FETCH_CLASS, Product::class);

        echo $this->views->render('products/search', [
            'products' => $products,
            'searchQuery' => $query,
            'title' => 'Tìm kiếm: ' . $query . ' - Luxury Watches'
        ]);
    }

    private function sendNotFound() {
        http_response_code(404);
        echo $this->views->render('errors/404', [
            'title' => 'Không Tìm Thấy Trang'
        ]);
    }
}