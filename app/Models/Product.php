<?php
namespace App\Models;

class Product extends Model {
    protected $table = 'products';
    protected $fillable = ['name', 'description', 'price', 'original_price', 'category_id', 'brand_id', 'sku', 'image', 'gallery', 'features', 'stock', 'featured', 'status'];

    public function category() {
        return Category::find($this->category_id);
    }

    public function brand() {
        return Brand::find($this->brand_id);
    }

    public function reviews() {
        $stmt = Review::getConnection()->prepare("SELECT * FROM reviews WHERE product_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, Review::class);
    }

    public function getAverageRating() {
        $reviews = $this->reviews();
        $count = count($reviews); 
        if ($count === 0) return 0;
        
        $total = 0;
        foreach ($reviews as $review) {
            $total += $review->rating;
        }
        
        return round($total / $count, 1); 
    }

    public function isInStock() {
        return $this->stock > 0;
    }

    public function getGallery() {
        return $this->gallery ? json_decode($this->gallery, true) : [];
    }

    public function getFeatures() {
        return $this->features ? json_decode($this->features, true) : [];
    }
}
