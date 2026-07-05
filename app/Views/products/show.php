<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<?php if (isset($_SESSION['alert'])): ?>
    <div class="alert alert-<?= $_SESSION['alert']['type'] ?> alert-dismissible fade show mt-3" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas <?= 
                $_SESSION['alert']['type'] === 'success' ? 'fa-check-circle' : 
                ($_SESSION['alert']['type'] === 'warning' ? 'fa-exclamation-triangle' : 'fa-times-circle')
            ?> me-2"></i>
            <span><?= $_SESSION['alert']['message'] ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const alertElement = document.querySelector('.alert');
            if (alertElement) {
                setTimeout(() => {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                        const alert = bootstrap.Alert.getOrCreateInstance(alertElement);
                        alert.close();
                    }
                }, 4000);
            }
        });
    </script>
    <?php unset($_SESSION['alert']); ?>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const alertElement = document.querySelector('.alert-success');
            if (alertElement) {
                if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                    setTimeout(() => {
                        const alert = bootstrap.Alert.getOrCreateInstance(alertElement);
                        if (alert) {
                            alert.close();
                        }
                    }, 3000);
                }
            }
        });
    </script>
<?php endif; ?>

<?php if (!empty($errors) && is_string($errors)): ?>
    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
        <?= $errors ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const alertElement = document.querySelector('.alert-warning');
            if (alertElement) {
                if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                    setTimeout(() => {
                        const alert = bootstrap.Alert.getOrCreateInstance(alertElement);
                        if (alert) {
                            alert.close();
                        }
                    }, 3000);
                }
            }
        });
    </script>
<?php endif; ?>
<?php if (!empty($errors) && is_string($errors)): ?>
    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
        <?= $errors ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const alertElement = document.querySelector('.alert-warning');
            if (alertElement) {
                if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                    setTimeout(() => {
                        const alert = bootstrap.Alert.getOrCreateInstance(alertElement);
                        if (alert) {
                            alert.close();
                        }
                    }, 3000);
                }
            }
        });
    </script>
<?php endif; ?>
<div class="row mb-5">
    <div class="col-md-6">
        <div class="product-images">
            <img src="<?= asset($product->image ?: 'images/default-watch.jpg') ?>" class="img-fluid rounded mb-3" style="height:600px;width:500px;object-fit:cover;" alt="<?= $this->e($product->name) ?>" id="main-image" >
            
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
                    <strong>Mã sản phẩm:</strong> <?= $this->e($product->sku) ?>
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
            <h5>Mô tả sản phẩm:</h5>
            <p><?= nl2br($this->e($product->description)) ?></p>
        </div>

        <?php if (!empty($product->getFeatures())): ?>
        <div class="product-features mb-4">
            <h5>Đặc điểm nổi bật</h5>
            <ul>
                <?php foreach ($product->getFeatures() as $feature): ?>
                <li><?= $this->e($feature) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form action="/cart/add" method="POST" class="d-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= $product->id ?>">
            
            <div class="row align-items-center mb-4">
                <div class="col-auto">
                    <label class="form-label"><strong>Số lượng:</strong></label>
                </div>
                <div class="col-auto">
                    <div class="input-group" style="width: 120px;">
                        <button type="button" class="btn btn-outline-secondary quantity-minus">-</button>
                        <input type="number" name="quantity" value="1" min="1" data-stock="<?= $product->stock ?>"class="form-control text-center quantity-input">
                        <button type="button" class="btn btn-outline-secondary quantity-plus">+</button>
                    </div>
                </div>
                <div class="col">
                    <span class="text-muted"><?= $product->stock ?> Sản phẩm có sẵn</span>
                </div>
            </div>
           <div class="row g-2 mb-4">
            <div class="col-6 d-grid">
                <button type="submit"
                        class="btn btn-primary btn-lg"
                        <?= $product->stock == 0 ? 'disabled' : '' ?>>
                    <i class="fas fa-shopping-cart me-2"></i>
                    <?= $product->stock == 0 ? 'Hết hàng' : 'Thêm vào giỏ hàng' ?>
                </button>
            </div>
        </form>
        <div class="col-6 d-grid">
            <form action="/buy-now" method="POST" id="buy-now-form">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                <input type="hidden" name="quantity" id="buy-now-quantity" value="1">
                <button type="submit"class="btn btn-danger btn-lg w-100"<?= $product->stock == 0 ? 'disabled' : '' ?>>
                    <i class="fas fa-bolt me-2"></i>Mua ngay</button>
            </form>
        </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                 <h5 class="mb-4">Tất cả đánh giá</h5>
             <?php if (count($reviews) > 0): ?>
                    <?php 
                    $currentUserId = auth() ? \App\Middleware\Auth::user()->id : null;
                    ?>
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
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><?= $this->e($review->title) ?></h6>
                            
                            <?php if ($currentUserId && $currentUserId == $review->user_id): ?>
                                <form action="/reviews/delete/<?= $review->id ?>" method="POST" style="display: inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Bạn có chắc muốn xóa đánh giá này?')">
                                        <i class="fas fa-trash"></i> Xóa
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                        
                        <p class="mb-0"><?= $this->e($review->comment) ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">Chưa có đánh giá nào cho sản phẩm này.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('page_specific_js') ?>
<script>
$(document).ready(function() {
    $('.gallery-thumb').click(function() {
        $('#main-image').attr('src', $(this).data('image'));
    });
    $('.quantity-plus').click(function () {
    let input = $(this).siblings('.quantity-input');
    let value = parseInt(input.val()) || 0;
    input.val(value + 1);
});
    $('.quantity-minus').click(function() {
        var input = $(this).siblings('.quantity-input');
        var value = parseInt(input.val());
        if (value > 1) {
            input.val(value - 1);
        }
    });
    $('.quantity-input').on('input', function() {
    let value = parseInt($(this).val()) || 1;
    let max = parseInt($(this).attr('max'));

    if (value < 1) {
        value = 1;
    }
    $(this).val(value);
});
$('form[action="/cart/add"]').submit(function(e) {

    let input = $('.quantity-input');
    let quantity = parseInt(input.val());
    let max = parseInt(input.attr('max'));

    if (quantity < 1) {
        e.preventDefault();
        alert('Số lượng không hợp lệ');
        return;
    }

    if (quantity > max) {
        e.preventDefault();
        return;
    }

});
    $('#buy-now-form').submit(function() {
    $('#buy-now-quantity').val($('.quantity-input').val());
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
    border: 1px solid #dee2e6; 
    padding: 0.25rem;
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