<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="row">
    <div class="col-lg-3">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Bộ lọc</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="/products">
                   
                    <div class="mb-3">
                        <label class="form-label fw-bold">Danh Mục</label>
                        <select name="category" class="form-select">
                            <option value="">Tất cả danh mục</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?= $category->id ?>" <?= $selectedCategory == $category->id ? 'selected' : '' ?>>
                                <?= $this->e($category->name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Thương Hiệu</label>
                        <select name="brand" class="form-select">
                            <option value="">Tất cả thương hiệu</option>
                            <?php foreach ($brands as $brand): ?>
                            <option value="<?= $brand->id ?>" <?= $selectedBrand == $brand->id ? 'selected' : '' ?>>
                                <?= $this->e($brand->name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Sắp xếp</label>
                        <select name="sort" class="form-select">
                            <option value="newest" <?= $sortBy == 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                            <option value="price_low" <?= $sortBy == 'price_low' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                            <option value="price_high" <?= $sortBy == 'price_high' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                            <option value="name" <?= $sortBy == 'name' ? 'selected' : '' ?>>Theo tên A-Z</option>
                        </select>
                    </div>
                    <a href="/products" class="btn btn-outline-secondary w-100 mt-2">Xóa bộ lọc</a>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Sản Phẩm</h2>
            <div class="text-muted">
                Hiển thị <?= count($products) ?> sản phẩm
            </div>
        </div>

        <?php if (empty($products)): ?>
        <div class="text-center py-5">
            <i class="fas fa-search fa-3x text-muted mb-3"></i>
            <h4>Không tìm thấy sản phẩm nào</h4>
            <p class="text-muted">Hãy thử điều chỉnh bộ lọc hoặc tìm kiếm với từ khóa khác</p>
            <a href="/products" class="btn btn-primary">Xem tất cả sản phẩm</a>
        </div>
        <?php else: ?>
        <div class="row">
            <?php foreach ($products as $product): ?>
            <div class="col-xl-4 col-lg-6 mb-4">
                <div class="card product-card h-100">
                    <?php if ($product->original_price && $product->original_price > $product->price): ?>
                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">Giảm <?= number_format(($product->original_price - $product->price) / $product->original_price * 100, 0) ?>%</span>
                    <?php endif; ?>
                    
                    <?php if ($product->stock == 0): ?>
                    <span class="badge bg-secondary position-absolute top-0 end-0 m-2">Hết hàng</span>
                    <?php endif; ?>

                    <img src="<?= asset($product->image ?: 'images/default-watch.jpg') ?>" class="card-img-top" alt="<?= $this->e($product->name) ?>" style="height: 200px; object-fit: cover;">
                    
                    <div class="card-body">
                        <h5 class="card-title"><?= $this->e($product->name) ?></h5>
                        <p class="card-text text-muted small"><?= $this->e($product->brand()->name ?? '') ?></p>
                        
                        <p class="card-text text-muted small"><?= substr($product->description, 0, 100) ?>...</p>
                        
                        <div class="price mb-2">
                            <span class="h5 text-primary"><?= number_format($product->price, 0, ',', '.') ?>₫</span>
                            <?php if ($product->original_price && $product->original_price > $product->price): ?>
                            <span class="text-muted text-decoration-line-through ms-2"><?= number_format($product->original_price, 0, ',', '.') ?>₫</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="rating mb-2">
                            <?php
                            $avgRating = $product->getAverageRating();
                            for ($i = 1; $i <= 5; $i++):
                            ?>
                            <i class="fas fa-star <?= $i <= $avgRating ? 'text-warning' : 'text-muted' ?>"></i>
                            <?php endfor; ?>
                            <small class="text-muted">(<?= count($product->reviews()) ?>)</small>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-transparent">
                        <form action="/cart/add" method="POST" class="d-grid">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= $product->id ?>">
                            <button type="submit" class="btn btn-primary" <?= $product->stock == 0 ? 'disabled' : '' ?>>
                                <?= $product->stock == 0 ? 'Hết hàng' : 'Thêm vào giỏ hàng' ?>
                            </button>
                        </form>
                        <a href="/products/<?= $product->id ?>" class="btn btn-outline-secondary mt-2 w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $this->stop() ?>
<?php $this->start('page_specific_js') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.querySelector('form[action="/products"]');

    filterForm.querySelectorAll('select').forEach(function (select) {
        select.addEventListener('change', function () {
            filterForm.submit();
        });
    });
});
</script>
<?php $this->stop() ?>