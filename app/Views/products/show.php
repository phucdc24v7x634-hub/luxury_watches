<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="row mb-5">
    <div class="col-md-6">
        <div class="product-images">
            <img src="<?= asset($product->image ?: 'images/default-watch.jpg') ?>" class="img-fluid rounded mb-3" alt="<?= $this->e($product->name) ?>" id="main-image">
            
            <?php if (!empty($product->getGallery())): ?>
            <div class="row">
                <?php foreach ($product->getGallery() as $index => $galleryImage): ?>
                <div class="col-3">
                    <img src="<?= asset($galleryImage) ?>" class="img-thumbnail gallery-thumb" alt="" data-image="<?= asset($galleryImage) ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Trang Chủ</a></li>
                <li class="breadcrumb-item"><a href="/products">Sản Phẩm</a></li>
                <li class="breadcrumb-item active"><?= $this->e($product->name) ?></li>
            </ol>
        </nav>

        <h1 class="h2"><?= $this->e($product->name) ?></h1>
        
        <div class="rating mb-3">
            <?php
            $avgRating = $product->getAverageRating();
            for ($i = 1; $i <= 5; $i++):
            ?>
            <i class="fas fa-star <?= $i <= $avgRating ? 'text-warning' : 'text-muted' ?>"></i>
            <?php endfor; ?>
          <span class="ms-2">(<?= count($product->reviews()) ?> đánh giá)</span>
        </div>

        <div class="price mb-3">
            <span class="h3 text-primary"><?= number_format($product->price, 0, ',', '.') ?>₫</span>
            <?php if ($product->original_price && $product->original_price > $product->price): ?>
            <span class="h5 text-muted text-decoration-line-through ms-2"><?= number_format($product->original_price, 0, ',', '.') ?>₫</span>
            <span class="badge bg-danger ms-2">Tiết kiệm <?= number_format($product->original_price - $product->price, 0, ',', '.') ?>₫</span>
            <?php endif; ?>
        </div>

        <div class="product-meta mb-4">
            <div class="row">
                <div class="col-6">
                    <strong>Thương hiệu:</strong> <?= $this->e($product->brand()->name ?? 'N/A') ?>
                </div>
                <div class="col-6">
                    <strong>Danh mục:</strong> <?= $this->e($product->category()->name ?? 'N/A') ?>
                </div>
                <div class="col-6">
                    <strong>SKU:</strong> <?= $this->e($product->sku) ?>
                </div>
                <div class="col-6">
                    <strong>Tình trạng:</strong>
                    <span class="badge <?= $product->stock > 0 ? 'bg-success' : 'bg-secondary' ?>">
                        <?= $product->stock > 0 ? 'Còn hàng' : 'Hết hàng' ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="product-description mb-4">
            <h5>Mô Tả Sản Phẩm</h5>
            <p><?= nl2br($this->e($product->description)) ?></p>
        </div>

        <?php if (!empty($product->getFeatures())): ?>
        <div class="product-features mb-4">
            <h5>Đặc Điểm Nổi Bật</h5>
            <ul>
                <?php foreach ($product->getFeatures() as $feature): ?>
                <li><?= $this->e($feature) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form action="/cart/add" method="POST" class="add-to-cart-form">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= $product->id ?>">
            
            <div class="row align-items-center mb-4">
                <div class="col-auto">
                    <label class="form-label"><strong>Số lượng:</strong></label>
                </div>
                <div class="col-auto">
                    <div class="input-group" style="width: 120px;">
                        <button type="button" class="btn btn-outline-secondary quantity-minus">-</button>
                        <input type="number" name="quantity" value="1" min="1" max="<?= $product->stock ?>" class="form-control text-center quantity-input">
                        <button type="button" class="btn btn-outline-secondary quantity-plus">+</button>
                    </div>
                </div>
                <div class="col">
                    <span class="text-muted"><?= $product->stock ?> sản phẩm có sẵn</span>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex">
                <button type="submit" class="btn btn-primary btn-lg flex-fill" <?= $product->stock == 0 ? 'disabled' : '' ?>>
                    <i class="fas fa-shopping-cart me-2"></i>
                    <?= $product->stock == 0 ? 'Hết Hàng' : 'Thêm Vào Giỏ Hàng' ?>
                </button>
                <button type="button" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-heart me-2"></i>Yêu Thích
                </button>
            </div>
        </form>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Đánh Giá Sản Phẩm</h5>
            </div>
            <div class="card-body">
             <?php if (count($reviews) > 0): ?>
                    <?php foreach ($reviews as $review): ?>
                    <div class="review-item border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <strong><?= $this->e($review->user()->full_name ?: $review->user()->username) ?></strong>
                            <small class="text-muted"><?= date('d/m/Y', strtotime($review->created_at)) ?></small>
                        </div>
                        <div class="rating mb-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?= $i <= $review->rating ? 'text-warning' : 'text-muted' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <h6><?= $this->e($review->title) ?></h6>
                        <p class="mb-0"><?= $this->e($review->comment) ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">Chưa có đánh giá nào cho sản phẩm này.</p>
                <?php endif; ?>
                <?php if (auth()): ?>
                <div class="mt-4">
                    <h6>Thêm Đánh Giá Của Bạn</h6>
                    <form action="/reviews" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= $product->id ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Đánh giá</label>
                            <div class="rating-input">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <input type="radio" name="rating" value="<?= $i ?>" id="rating-<?= $i ?>" required>
                                <label for="rating-<?= $i ?>" class="star-label"><i class="fas fa-star"></i></label>
                                <?php endfor; ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Tiêu đề</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nội dung đánh giá</label>
                            <textarea name="comment" class="form-control" rows="3" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Gửi Đánh Giá</button>
                    </form>
                </div>
                <?php else: ?>
                <div class="text-center py-3">
                    <p>Vui lòng <a href="/login">đăng nhập</a> để đánh giá sản phẩm này.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php if (count($relatedProducts) > 0): ?>
<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-4">Sản Phẩm Liên Quan</h3>
        <div class="row">
            <?php foreach ($relatedProducts as $relatedProduct): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <img src="<?= asset($relatedProduct->image ?: 'images/default-watch.jpg') ?>" class="card-img-top" alt="<?= $this->e($relatedProduct->name) ?>">
                    <div class="card-body">
                        <h6 class="card-title"><?= $this->e($relatedProduct->name) ?></h6>
                        <div class="price">
                            <span class="text-primary"><?= number_format($relatedProduct->price, 0, ',', '.') ?>₫</span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="/products/<?= $relatedProduct->id ?>" class="btn btn-outline-primary w-100">Xem Chi Tiết</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $this->stop() ?>

<?php $this->start('page_specific_js') ?>
<script>
$(document).ready(function() {
    $('.gallery-thumb').click(function() {
        $('#main-image').attr('src', $(this).data('image'));
    });

    $('.quantity-plus').click(function() {
        var input = $(this).siblings('.quantity-input');
        var max = parseInt(input.attr('max'));
        var value = parseInt(input.val());
        if (value < max) {
            input.val(value + 1);
        }
    });

    $('.quantity-minus').click(function() {
        var input = $(this).siblings('.quantity-input');
        var value = parseInt(input.val());
        if (value > 1) {
            input.val(value - 1);
        }
    });
    $('.rating-input input').change(function() {
        var rating = $(this).val();
        $('.rating-input .star-label').removeClass('active');
        $(this).nextAll('.star-label').addBack().addClass('active');
    });
});
</script>
<style>
.gallery-thumb {
    cursor: pointer;
    transition: opacity 0.3s;
}
.gallery-thumb:hover {
    opacity: 0.7;
}
.rating-input {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
}
.rating-input input {
    display: none;
}
.rating-input .star-label {
    color: #ddd;
    cursor: pointer;
    font-size: 1.5rem;
    margin-right: 5px;
}
.rating-input input:checked ~ .star-label,
.rating-input .star-label.active,
.rating-input .star-label:hover,
.rating-input .star-label:hover ~ .star-label {
    color: #ffc107;
}
</style>
<?php $this->stop() ?>