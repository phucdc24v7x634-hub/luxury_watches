<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php
$getStatusBadgeClass = function($status) {
    $classes = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger'
    ];
    return $classes[$status] ?? 'secondary';
};

$getStatusText = function($status) {
    $texts = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'shipped' => 'Đang giao hàng',
        'delivered' => 'Đã giao hàng',
        'cancelled' => 'Đã hủy'
    ];
    return $texts[$status] ?? $status;
};

$getPaymentMethodText = function($method) {
    $texts = [
        'cod' => 'Thanh toán khi nhận hàng',
        'banking' => 'Chuyển khoản ngân hàng',
        'momo' => 'Ví MoMo'
    ];
    return $texts[$method] ?? $method;
};
?>

<?php $this->start('page') ?>
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Trang Chủ</a></li>
                <li class="breadcrumb-item"><a href="/orders">Đơn Hàng</a></li>
                <li class="breadcrumb-item active"><?= $order->order_number ?></li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Đơn Hàng #<?= $order->order_number ?></h1>
            <span class="badge bg-<?= $getStatusBadgeClass($order->status) ?> fs-6">
                <?= $getStatusText($order->status) ?>
            </span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Chi Tiết Đơn Hàng</h5>
            </div>
            <div class="card-body">
                <?php foreach ($orderItems as $item): ?>
                    <?php $product = $item->product(); ?>
                    <div class="row align-items-center border-bottom pb-3 mb-3">
                        <div class="col-md-2">
                            <img src="<?= asset($product->image ?: 'images/default-watch.jpg') ?>" 
                                 alt="<?= $this->e($product->name) ?>" class="img-fluid rounded">
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-1"><?= $this->e($product->name) ?></h6>
                            <p class="text-muted small mb-0"><?= $this->e($product->brand()->name ?? '') ?></p>
                        </div>
                        <div class="col-md-2 text-center">
                            <span class="text-muted">Số lượng: <?= $item->quantity ?></span>
                        </div>
                        <div class="col-md-2 text-end">
                            <strong><?= number_format($item->subtotal, 0, ',', '.') ?>₫</strong>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="row mt-3">
                    <div class="col-6"><strong>Tạm tính:</strong></div>
                    <div class="col-6 text-end">
                        <span><?= number_format($order->total_amount, 0, ',', '.') ?>₫</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6"><strong>Phí vận chuyển:</strong></div>
                    <div class="col-6 text-end"><span>Miễn phí</span></div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6"><strong>Tổng cộng:</strong></div>
                    <div class="col-6 text-end">
                        <strong class="h5"><?= number_format($order->total_amount, 0, ',', '.') ?>₫</strong>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($order->status === 'pending'): ?>
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Thao Tác Đơn Hàng</h6>
                <form action="/orders/cancel/<?= $order->id ?>" method="POST" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger" 
                            onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                        <i class="fas fa-times me-2"></i>Hủy Đơn Hàng
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Thông Tin Đơn Hàng</h5></div>
            <div class="card-body">
                <div class="mb-3"><strong>Mã đơn hàng:</strong><br><?= $order->order_number ?></div>
                <div class="mb-3"><strong>Ngày đặt:</strong><br><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></div>
                <div class="mb-3"><strong>Phương thức thanh toán:</strong><br><?= $getPaymentMethodText($order->payment_method) ?></div>
                <div class="mb-3">
                    <strong>Trạng thái thanh toán:</strong><br>
                    <span class="badge bg-<?= $order->payment_status === 'paid' ? 'success' : 'warning' ?>">
                        <?= $order->payment_status === 'paid' ? 'Đã thanh toán' : 'Chờ thanh toán' ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h5 class="mb-0">Thông Tin Giao Hàng</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Địa chỉ giao hàng:</strong><br>
                    <?= nl2br($this->e($order->shipping_address)) ?>
                </div>
                <?php if ($order->billing_address): ?>
                <div class="mb-3">
                    <strong>Địa chỉ thanh toán:</strong><br>
                    <?= nl2br($this->e($order->billing_address)) ?>
                </div>
                <?php endif; ?>
                <?php if ($order->notes): ?>
                <div class="mb-3">
                    <strong>Ghi chú:</strong><br>
                    <?= nl2br($this->e($order->notes)) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>
