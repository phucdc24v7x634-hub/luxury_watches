<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 bg-dark text-white vh-100">
            <div class="p-3">
                <h4 class="text-center mb-4">Admin Panel</h4>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="/admin" class="nav-link active">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/products" class="nav-link text-white">
                            <i class="fas fa-box me-2"></i>Sản Phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/orders" class="nav-link text-white">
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
                <h1 class="h3 mb-4">Dashboard</h1>
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?= $totalProducts ?></h4>
                                        <p class="mb-0">Sản Phẩm</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-box fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?= $totalOrders ?></h4>
                                        <p class="mb-0">Đơn Hàng</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-shopping-bag fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?= $totalUsers ?></h4>
                                        <p class="mb-0">Người Dùng</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Đơn Hàng Gần Đây</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentOrders)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Mã ĐH</th>
                                            <th>Khách Hàng</th>
                                            <th>Tổng Tiền</th>
                                            <th>Trạng Thái</th>
                                            <th>Ngày Đặt</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td><?= $order->order_number ?></td>
                                            <td>User #<?= $order->user_id ?></td>
                                            <td><?= number_format($order->total_amount, 0, ',', '.') ?>₫</td>
                                            <td>
                                                <span class="badge bg-<?= 
                                                    $order->status === 'pending' ? 'warning' : 
                                                    ($order->status === 'confirmed' ? 'info' : 
                                                    ($order->status === 'shipped' ? 'primary' : 
                                                    ($order->status === 'delivered' ? 'success' : 'danger'))) 
                                                ?>">
                                                    <?= 
                                                    $order->status === 'pending' ? 'Chờ xác nhận' : 
                                                    ($order->status === 'confirmed' ? 'Đã xác nhận' : 
                                                    ($order->status === 'shipped' ? 'Đang vận chuyển' : 
                                                    ($order->status === 'delivered' ? 'Đã giao' : 'Hủy'))) 
                                                    ?>
                                                </span>
                                            </td>
                                            <td><?= date('d/m/Y', strtotime($order->created_at)) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">Chưa có đơn hàng nào.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>