<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class HomeController extends Controller {
    public function index() {
  
        $featuredProducts = Product::whereMultiple([
            'featured' => 1,
            'status' => 'active'
        ]);

      
        $allProducts = Product::whereMultiple(['status' => 'active']);
        $newProducts = array_filter($allProducts, function($product) {
            return strtotime($product->created_at) >= strtotime('-7 days');
        });

        $categories = Category::all();
        $brands = Brand::all();

        echo $this->views->render('home', [
            'featuredProducts' => $featuredProducts,
            'newProducts' => $newProducts,
            'categories' => $categories,
            'brands' => $brands,
            'title' => 'Trang Chủ - Luxury Watches'
        ]);
    }

    public function about() {
        echo $this->views->render('about', [
            'title' => 'Về Chúng Tôi - Luxury Watches'
        ]);
    }

    public function contact() {
        echo $this->views->render('contact', [
            'title' => 'Liên Hệ - Luxury Watches'
        ]);
    }
}
