<?php $this->layout('layouts/default', ['title' => $title]) ?>
<?php $this->start('page') ?>
<section class="hero-section bg-dark text-white py-5 mb-5">
    <div class="container">

        <div class="row text-center mb-4">
            <div class="col-12">
                <h1 class="display-4 fw-bold mb-4">Đồng Hồ Cao Cấp Chính Hãng</h1>
                <p class="lead mb-4">Khám phá bộ sưu tập đồng hồ luxury với thiết kế tinh xảo và chất lượng vượt trội.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded hero-carousel">
                        <div class="carousel-item active">
                            <img src="<?= asset('images/background.jpg') ?>" class="d-block w-100" alt="Đồng hồ cao cấp" style="height:350px;object-fit:cover;">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</section>
<section class="brand-showcase mb-5">
    <div class="container">
        <h2 class="text-center mb-5">Bộ sưu tập độc quyền với những thương hiệu nổi tiếng</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card brand-showcase-card h-100 border-0 shadow-sm">
                    <img src="<?= asset('images/rolex1.jpg') ?>" class="card-img-top" style="height:500px;object-fit:cover;" alt="Rolet Classic">
                    <div class="card-body text-center">
                        <img src="<?= asset('images/logorolex.jpg') ?>" class="mb-3" style="height:120px;width:145px" alt="Rolet Logo">
                        <h5 class="card-title">Dòng Rolex Classic</h5>
                        <p class="text-muted">Thanh lịch và tinh tế với thiết kế cổ điển</p>
                        <a href="/products?brand=rolet" class="btn btn-outline-primary">Khám phá</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card brand-showcase-card h-100 border-0 shadow-sm">
                    <img src="<?= asset('images/omega1.jpg') ?>" class="card-img-top" style="height:500px;object-fit:cover;" alt="Omega Sport">
                    <div class="card-body text-center">
                        <img src="<?= asset('images/logo_omega.jpg') ?>" class="mb-3" style="height:120px;width:120px" alt="Omega Logo">
                        <h5 class="card-title">Dòng Omega Sport</h5>
                        <p class="text-muted">Mạnh mẽ và năng động cho cuộc sống hiện đại</p>
                        <a href="/products?brand=omega" class="btn btn-outline-primary">Khám phá</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card brand-showcase-card h-100 border-0 shadow-sm">
                    <img src="<?= asset('images/cartier1.jpg') ?>" class="card-img-top" style="height:500px;object-fit:cover;" alt="Carrier Luxury">
                    <div class="card-body text-center">
                        <img src="<?= asset('images/logo_cartier.jpg') ?>" class="mb-3" style="height:120px;width:110px" alt="Carrier Logo">
                        <h5 class="card-title">Dòng Carrier Luxury</h5>
                        <p class="text-muted">Sang trọng đẳng cấp dành cho giới thượng lưu</p>
                        <a href="/products?brand=carrier" class="btn btn-outline-primary">Khám phá</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="special-products bg-light py-5 mb-5">
    <div class="container">
        <h2 class="text-center mb-5">Sản phẩm đặc biệt</h2>
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card special-card h-100 shadow-sm">
                    <div class="row g-0 h-100">
                        <div class="col-12">
                            <img src="<?= asset('images/men_watch.jpg') ?>" class="img-fluid w-100" style="height:600px;object-fit:cover;" alt="Đồng hồ nam">
                        </div>
                        <div class="col-12">
                            <div class="card-body d-flex flex-column h-100 justify-content-center text-center">
                                <h3>Đồng hồ nam</h3>
                                <p class="text-muted">Phong cách mạnh mẽ, lịch lãm dành cho phái mạnh</p>
                                <a href="/products?category=men" class="btn btn-outline-primary mt-3">Khám phá ngay</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card special-card h-100 shadow-sm">
                    <div class="row g-0 h-100">
                        <div class="col-12">
                            <img src="<?= asset('images/women_watch.jpg') ?>" class="img-fluid w-100" style="height:600px;object-fit:cover;" alt="Đồng hồ nữ">
                        </div>
                        <div class="col-12">
                            <div class="card-body d-flex flex-column h-100 justify-content-center text-center">
                                <h3>Đồng hồ nữ</h3>
                                <p class="text-muted">Thanh lịch, tinh tế dành cho phái đẹp</p>
                                <a href="/products?category=women" class="btn btn-outline-primary mt-3">Khám phá ngay</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card special-card h-100 shadow-sm">
                    <div class="row g-0 h-100">
                        <div class="col-12">
                            <img src="<?= asset('images/couple_watch.jpg') ?>" class="img-fluid w-100" style="height:600px;object-fit:cover;" alt="Đồng hồ đôi">
                        </div>
                        <div class="col-12">
                            <div class="card-body d-flex flex-column h-100 justify-content-center text-center">
                                <h3>Đồng hồ đôi</h3>
                                <p class="text-muted">Cặp đôi hoàn hảo, thể hiện tình yêu vĩnh cửu</p>
                                <a href="/products?category=couple" class="btn btn-outline-primary mt-3">Khám phá ngay</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="featured-products mb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Sản phẩm nổi bật</h2>
            <a href="/products" class="btn btn-outline-primary">Xem tất cả</a>
        </div>
        <div class="row">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <?php if ($product->original_price && $product->original_price > $product->price): ?>
                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                        Giảm <?= number_format(($product->original_price - $product->price) / $product->original_price * 100, 0) ?>%
                    </span>
                    <?php endif; ?>

                    <img src="<?= asset($product->image ?: 'images/default-watch.jpg') ?>" 
                         class="card-img-top" style="height:250px;object-fit:cover;" alt="<?= $this->e($product->name) ?>">

                    <div class="card-body">
                        <h5 class="card-title"><?= $this->e($product->name) ?></h5>
                        <p class="text-muted"><?= $this->e($product->brand()->name ?? '') ?></p>

                        <div class="price mb-2">
                            <span class="h5 text-primary"><?= number_format($product->price, 0, ',', '.') ?>₫</span>
                            <?php if ($product->original_price > $product->price): ?>
                            <span class="text-muted text-decoration-line-through ms-2">
                                <?= number_format($product->original_price, 0, ',', '.') ?>₫
                            </span>
                            <?php endif; ?>
                        </div>

                        <div class="rating mb-2">
                            <?php $avgRating = $product->getAverageRating(); ?>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?= $i <= $avgRating ? 'text-warning' : 'text-muted' ?>"></i>
                            <?php endfor; ?>
                            <small class="text-muted">(<?= count($product->reviews()) ?>)</small>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent border-top-0">
                        <form action="/cart/add" method="POST" class="d-grid">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= $product->id ?>">
                            <button type="submit" class="btn btn-primary" <?= $product->stock == 0 ? 'disabled' : '' ?>>
                                <?= $product->stock == 0 ? 'Hết hàng' : 'Thêm vào giỏ' ?>
                            </button>
                        </form>
                        <a href="/products/<?= $product->id ?>" class="btn btn-outline-secondary mt-2 w-100">Xem chi tiết</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="features-section bg-white py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <img src="<?= asset('images/warranty.jpg') ?>" class="img-fluid rounded-circle mb-3" style="width:80px;height:80px;object-fit:cover;" alt="Bảo hành">
                <h5>Bảo hành chính hãng</h5>
                <p class="text-muted">Bảo hành 2-5 năm toàn cầu</p>
            </div>
            <div class="col-md-3">
                <img src="<?= asset('images/freeship.jpg') ?>" class="img-fluid rounded-circle mb-3" style="width:80px;height:80px;object-fit:cover;" alt="Vận chuyển">
                <h5>Miễn phí vận chuyển</h5>
                <p class="text-muted">Giao hàng toàn quốc miễn phí</p>
            </div>
            <div class="col-md-3">
                <img src="<?= asset('images/return.jpg') ?>" class="img-fluid rounded-circle mb-3" style="width:80px;height:80px;object-fit:cover;" alt="Đổi trả">
                <h5>Đổi trả dễ dàng</h5>
                <p class="text-muted">Đổi trả trong 7 ngày</p>
            </div>
            <div class="col-md-3">
                <img src="<?= asset('images/service.jpg') ?>" class="img-fluid rounded-circle mb-3" style="width:80px;height:80px;object-fit:cover;" alt="Hỗ trợ">
                <h5>Hỗ trợ 24/7</h5>
                <p class="text-muted">Tư vấn chuyên nghiệp mọi lúc</p>
            </div>
        </div>
    </div>
</section>

<?php $this->stop() ?>