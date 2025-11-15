<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông Tin Giao Hàng</h5>
            </div>
            <div class="card-body">
                <form action="/orders" method="POST" id="checkout-form">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Họ và tên *</label>
                                <input type="text" class="form-control" name="full_name" 
                                       value="<?= $this->e($user->full_name) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại *</label>
                                <input type="tel" class="form-control" name="phone" 
                                       value="<?= $this->e($user->phone) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Địa chỉ giao hàng *</label>
                        <textarea class="form-control" name="shipping_address" rows="3" required><?= $this->e($user->address) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Địa chỉ thanh toán</label>
                        <textarea class="form-control" name="billing_address" rows="3"><?= $this->e($user->address) ?></textarea>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="same-address">
                            <label class="form-check-label" for="same-address">
                                Giống địa chỉ giao hàng
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phương thức thanh toán *</label>
                        <select class="form-select" name="payment_method" required>
                            <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                            <option value="banking">Chuyển khoản ngân hàng</option>
                            <option value="momo">Ví MoMo</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ghi chú đơn hàng</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Ghi chú về đơn hàng..."></textarea>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Đơn Hàng Của Bạn</h5>
            </div>
            <div class="card-body">
                <?php foreach ($cartItems as $item): ?>
                <?php $product = $item->product(); ?>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="mb-0"><?= $this->e($product->name) ?></h6>
                        <small class="text-muted">Số lượng: <?= $item->quantity ?></small>
                    </div>
                    <span><?= number_format($item->quantity * $product->price, 0, ',', '.') ?>₫</span>
                </div>
                <?php endforeach; ?>

                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Tổng cộng:</strong>
                    <strong><?= number_format($totalAmount, 0, ',', '.') ?>₫</strong>
                </div>

                <button type="submit" form="checkout-form" class="btn btn-primary w-100 btn-lg mt-3">
                    <i class="fas fa-shopping-bag me-2"></i>
                    Đặt Hàng
                </button>

                <div class="mt-3 text-center">
                    <small class="text-muted">
                        Bằng cách đặt hàng, bạn đồng ý với <a href="#">điều khoản</a> của chúng tôi
                    </small>
                </div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="mb-3">Thông Tin Bảo Mật</h6>
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-lock text-success me-2"></i>
                    <small>Thanh toán an toàn với SSL</small>
                </div>
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-shield-alt text-success me-2"></i>
                    <small>Bảo vệ thông tin cá nhân</small>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-truck text-success me-2"></i>
                    <small>Giao hàng toàn quốc</small>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>

<?php $this->start('page_specific_js') ?>
<script>
$(document).ready(function() {
    $('#same-address').change(function() {
        if ($(this).is(':checked')) {
            var shippingAddress = $('textarea[name="shipping_address"]').val();
            $('textarea[name="billing_address"]').val(shippingAddress);
        } else {
            $('textarea[name="billing_address"]').val('');
        }
    });
});
</script>
<?php $this->stop() ?>