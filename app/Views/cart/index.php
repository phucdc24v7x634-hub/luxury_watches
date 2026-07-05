<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="row">
    <div class="col-12">
        <h1 class="h2 mb-4">Giỏ hàng</h1>
    </div>
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <div><?= $this->e($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= $this->e($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>
</div>

<?php if (count($cartItems) === 0): ?>
<div class="text-center py-5">
    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
    <h3>Giỏ hàng của bạn đang trống</h3>
    <p class="text-muted mb-4">Hãy khám phá các sản phẩm và thêm vào giỏ hàng!</p>
    <a href="/products" class="btn btn-primary btn-lg">Mua sắm ngay</a>
</div>
<?php else: ?>
<div class="row">
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <?php foreach ($cartItems as $item): ?>
                <?php $product = $item->product(); ?>
                <div class="cart-item row align-items-center border-bottom pb-3 mb-3">
                    <div class="col-md-2">
                        <img src="<?= asset($product->image ?: 'images/default-watch.jpg') ?>" alt="<?= $this->e($product->name) ?>" class="img-fluid rounded">
                    </div>
                    <div class="col-md-4">
                        <h5 class="h6"><?= $this->e($product->name) ?></h5>
                        <p class="text-muted small mb-0"><?= $this->e($product->brand()->name ?? '') ?></p>
                    </div>
                    <div class="col-md-2">
                        <span class="h6"><?= number_format($product->price, 0, ',', '.') ?>₫</span>
                    </div>
                    <div class="col-md-2">
                    <div class="input-group input-group-sm">
                        <form action="/cart/update/<?= $item->id ?>" method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="decrease">
                            <button type="submit" class="btn btn-outline-secondary" <?= $item->quantity <= 1 ? 'disabled' : '' ?>>-</button>
                        </form>
                        <span class="form-control text-center"><?= $item->quantity ?></span>
                        <form action="/cart/update/<?= $item->id ?>" method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="increase">
                            <button type="submit" class="btn btn-outline-secondary">+</button>
                        </form>
                        
                    </div>
                </div>
                    <div class="col-md-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h6 item-subtotal"><?= number_format($item->quantity * $product->price, 0, ',', '.') ?>₫</span>
                            <form action="/cart/remove/<?= $item->id ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-link text-danger p-0 ms-2" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="d-flex justify-content-between mt-3">
                    <a href="/products" class="btn btn-outline-primary">Tiếp tục mua sắm</a>
                    <form action="/cart/clear" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')">
                            Xóa tất cả giỏ hàng
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tóm tắt đơn hàng</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tạm tính:</span>
                    <span id="subtotal"><?= number_format($totalAmount, 0, ',', '.') ?>₫</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Phí vận chuyển:</span>
                    <span>Miễn phí</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <strong>Tổng cộng:</strong>
                    <strong id="total"><?= number_format($totalAmount, 0, ',', '.') ?>₫</strong>
                </div>
                
                <a href="/checkout" class="btn btn-primary w-100 btn-lg">Thanh toán</a>
                
                <div class="mt-3 text-center">
                    <small class="text-muted">
                        <i class="fas fa-lock me-1"></i>
                        Thanh toán an toàn và bảo mật
                    </small>
                </div>
            </div>
        </div>

  
        <div class="card mt-3">
            <div class="card-body text-center">
                <div class="row">
                    <div class="col-4">
                        <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                        <p class="small mb-0">Bảo mật</p>
                    </div>
                    <div class="col-4">
                        <i class="fas fa-truck fa-2x text-primary mb-2"></i>
                        <p class="small mb-0">Giao hàng</p>
                    </div>
                    <div class="col-4">
                        <i class="fas fa-undo fa-2x text-primary mb-2"></i>
                        <p class="small mb-0">Đổi trả</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $this->stop() ?>

<?php $this->start('page_specific_js') ?>
