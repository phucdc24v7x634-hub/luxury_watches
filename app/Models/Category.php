<?php
namespace App\Models;

class Category extends Model {
    protected $table = 'categories';
    protected $fillable = ['name', 'description', 'image'];

    public function products() {
        return Product::where('category_id', $this->id);
    }

    public function getProductCount() {
        return count($this->products()); 
    }
}