<?php
namespace App\Models;

class Brand extends Model {
    protected $table = 'brands';
    protected $fillable = ['name', 'description', 'country', 'established_year'];

    public function products() {
        return Product::where('brand_id', $this->id);
    }

    public function getProductCount() {
        return count($this->products());
    }
}
