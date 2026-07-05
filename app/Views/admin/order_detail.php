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
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 bg-dark text-white vh-100">
            <div class="p-3">
                <h4 class="text-center mb-4">Admin Panel</h4>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="/admin" class="nav-link text-white">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/products" class="nav-link text-white">
                            <i class="fas fa-box me-2"></i>Sản Phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/orders" class="nav-link active">
                            <i class="fas fa-shopping-bag me-2"></i>Đơn Hàng
                        </a>
                    </li>
                    <?php if (\App\Middleware\Auth::canManageUsers()): ?>
                    <li class="nav-item">
                        <a href="/admin/users" class="nav-link text-white">
                            <i class="fas fa-users me-2"></i>Người Dùng
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item mt-4">
                        <a href="/" class="nav-link text-warning">
                            <i class="fas fa-home me-2"></i>Về Trang Chủ
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="col-md-9 col-lg-10">
            <div class="p-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="/admin/orders">Đơn Hàng</a></li>
                        <li class="breadcrumb-item active"><?= $order->order_number ?></li>
                    </ol>
                </nav>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $_SESSION['success'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $_SESSION['error'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Đơn Hàng #<?= $order->order_number ?></h1>
                    <span class="badge bg-<?= $getStatusBadgeClass($order->status) ?> fs-6">
                        <?= $getStatusText($order->status) ?>
                    </span>
                </div>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Chi tiết đơn hàng</h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($orderItems as $item): ?>
                                    <?php $product = $item->product(); ?>
                                    <div class="row align-items-center border-bottom pb-3 mb-3">
                                        <div class="col-md-2">
                                            <img src="<?= asset($product->image ?: 'images/default-watch.jpg') ?>" 
                                                 alt="<?= $this->e($product->name) ?>" class="img-fluid rounded" style="max-height: 80px;">
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="mb-1"><?= $this->e($product->name) ?></h6>
                                            <p class="text-muted small mb-0"><?= $this->e($product->brand()->name ?? '') ?></p>
                                            <p class="text-muted small mb-0">SKU: <?= $this->e($product->sku) ?></p>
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
                        <div class="mt-4 mb-4">
                        <a href="/admin/orders" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Quay lại danh sách
                        </a>
                    </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Thông tin đơn hàng</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Mã đơn hàng:</strong><br>
                                    <?= $order->order_number ?>
                                </div>
                                <div class="mb-3">
                                    <strong>Ngày đặt:</strong><br>
                                    <?= date('d/m/Y H:i', strtotime($order->created_at)) ?>
                                </div>
                                <div class="mb-3">
                                    <strong>Phương thức thanh toán:</strong><br>
                                    <?= $getPaymentMethodText($order->payment_method) ?>
                                </div>
                                <div class="mb-3">
                                    <strong>Trạng thái thanh toán:</strong><br>
                                    <span class="badge bg-<?= 
                                        $order->payment_status === 'paid' ? 'success' : 
                                        ($order->payment_status === 'failed' ? 'danger' : 'warning') 
                                    ?>">
                                        <?= $order->payment_status === 'paid' ? 'Đã thanh toán' : 
                                            ($order->payment_status === 'failed' ? 'Thất bại' : 'Chờ thanh toán') 
                                        ?>
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <strong>Cập nhật trạng thái:</strong>
                                    <form action="/admin/orders/update/<?= $order->id ?>" method="POST" class="mt-2">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <select name="status" class="form-select" onchange="this.form.submit()">
                                            <option value="pending" <?= $order->status === 'pending' ? 'selected' : '' ?>>Chờ xác nhận</option>
                                            <option value="confirmed" <?= $order->status === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
                                            <option value="shipped" <?= $order->status === 'shipped' ? 'selected' : '' ?>>Đang giao</option>
                                            <option value="delivered" <?= $order->status === 'delivered' ? 'selected' : '' ?>>Đã giao</option>
                                            <option value="cancelled" <?= $order->status === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                                        </select>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Thông tin khách hàng</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Họ tên:</strong><br>
                                    <?= $this->e($user ? $user->displayName() : 'N/A') ?> 
                                </div>
                                <div class="mb-3">
                                    <strong>Email:</strong><br>
                                    <?= $this->e($user->email ?? 'N/A') ?>
                                </div>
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
                          
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>