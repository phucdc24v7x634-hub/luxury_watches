<?php $this->layout('layouts/default', ['title' => $title]) ?>
<?php $this->start('page') ?>

<section class="hero-section bg-dark text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Đồng Hồ Cao Cấp Chính Hãng</h1>
                <p class="lead mb-4">Khám phá bộ sưu tập đồng hồ luxury với thiết kế tinh xảo và chất lượng vượt trội. Mỗi chiếc đồng hồ là một tác phẩm nghệ thuật.</p>
                <a href="/products" class="btn btn-primary btn-lg">Mua Sắm Ngay</a>
            </div>
            <div class="col-lg-6">
                <img src="<?= asset('images/hero/hero-watch.png') ?>" alt="Luxury Watch" class="img-fluid rounded">
            </div>
        </div>
    </div>
</section>

<section class="categories-section mb-5">
    <div class="container">
        <h2 class="text-center mb-4">Danh Mục Nổi Bật</h2>
        <div class="row">
            <?php foreach ($categories as $category): ?>
            <div class="col-md-4 mb-4">
                <div class="card category-card h-100 overflow-hidden">
                    <img src="<?= asset('images/categories/' . ($category->image ?: 'default.jpg')) ?>" 
                         class="card-img-top" alt="<?= $this->e($category->name) ?>" 
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= $this->e($category->name) ?></h5>
                        <p class="card-text"><?= $this->e($category->description) ?></p>
                        <a href="/products?category=<?= $category->id ?>" class="btn btn-outline-primary">
                            Xem Sản Phẩm
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="featured-products mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Sản Phẩm Nổi Bật</h2>
            <a href="/products" class="btn btn-outline-primary">Xem Tất Cả</a>
        </div>
        <div class="row">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <?php if ($product->original_price && $product->original_price > $product->price): ?>
                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">Giảm <?= number_format(($product->original_price - $product->price) / $product->original_price * 100, 0) ?>%</span>
                    <?php endif; ?>
                    
                    <img src="<?= asset($product->image ?: 'images/default-watch.jpg') ?>" 
                         class="card-img-top" alt="<?= $this->e($product->name) ?>"
                         style="height: 250px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $this->e($product->name) ?></h5>
                        <p class="card-text text-muted"><?= $this->e($product->brand()->name ?? '') ?></p>
                        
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
                                <?= $product->stock == 0 ? 'Hết Hàng' : 'Thêm Vào Giỏ' ?>
                            </button>
                        </form>
                        <a href="/products/<?= $product->id ?>" class="btn btn-outline-secondary mt-2 w-100">Xem Chi Tiết</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="brands-section mb-5">
    <div class="container">
        <h2 class="text-center mb-4">Thương Hiệu Đối Tác</h2>
        <div class="row justify-content-center align-items-center">
            <?php foreach ($brands as $brand): ?>
            <div class="col-lg-2 col-md-3 col-4 text-center mb-3">
                <div class="brand-logo p-3 bg-white rounded shadow-sm">
                    <img src="<?= asset('images/brands/' . ($brand->logo ?: 'default.png')) ?>" 
                         alt="<?= $this->e($brand->name) ?>" 
                         class="img-fluid" style="max-height: 60px; width: auto;">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="features-section bg-light py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="feature-icon mb-3">
                    <img src="<?= asset('images/features/warranty.jpg') ?>" alt="Bảo Hành" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                </div>
                <h5>Bảo Hành Chính Hãng</h5>
                <p class="text-muted">Bảo hành 2-5 năm tùy thương hiệu</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon mb-3">
                    <img src="<?= asset('images/features/shipping.jpg') ?>" alt="Vận Chuyển" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                </div>
                <h5>Miễn Phí Vận Chuyển</h5>
                <p class="text-muted">Miễn phí vận chuyển toàn quốc</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon mb-3">
                    <img src="<?= asset('images/features/exchange.jpg') ?>" alt="Đổi Trả" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                </div>
                <h5>Đổi Trả Dễ Dàng</h5>
                <p class="text-muted">Đổi trả trong 7 ngày nếu có lỗi</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon mb-3">
                    <img src="<?= asset('images/features/support.jpg') ?>" alt="Hỗ Trợ" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                </div>
                <h5>Hỗ Trợ 24/7</h5>
                <p class="text-muted">Đội ngũ tư vấn chuyên nghiệp</p>
            </div>
        </div>
    </div>
</section>

<?php $this->stop() ?>
