<?php $this->layout('layouts/default', ['title' => $title]) ?>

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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">Chi tiết người dùng</h1>
                    <a href="/admin/users" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Quay lại
                    </a>
                </div>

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

                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-user me-2"></i>Thông tin người dùng
                                </h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">ID:</th>
                                        <td><?= $user->id ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tên đăng nhập:</th>
                                        <td><?= $user->username ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td><?= $user->email ?></td>
                                    </tr>
                                    <tr>
                                        <th>Họ và tên:</th>
                                        <td><?= $user->full_name ?: 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Số điện thoại:</th>
                                        <td><?= $user->phone ?: 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Địa chỉ:</th>
                                        <td><?= $user->address ?: 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                    <th>Vai trò:</th>
                                    <td>
                                        <?php
                                        if ($user->role == 'admin') {
                                            $badge = 'bg-danger';
                                            $roleName = 'Admin';
                                        } elseif ($user->role == 'staff') {
                                            $badge = 'bg-warning text-dark';
                                            $roleName = 'Nhân viên';
                                        } else {
                                            $badge = 'bg-primary';
                                            $roleName = 'Khách hàng';
                                        }
                                        ?>

                                        <span class="badge <?= $badge ?>">
                                            <?= $roleName ?>
                                        </span>
                                    </td>
                                </tr>
                                    <tr>
                                        <th>Ngày đăng ký:</th>
                                        <td><?= date('d/m/Y H:i', strtotime($user->created_at)) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Cập nhật cuối:</th>
                                        <td><?= date('d/m/Y H:i', strtotime($user->updated_at)) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-bar me-2"></i>Thống kê mua hàng
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6 mb-3">
                                        <div class="border rounded p-3">
                                            <h3 class="text-primary"><?= $totalOrders ?></h3>
                                            <small class="text-muted">Tổng đơn hàng</small>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="border rounded p-3">
                                            <h3 class="text-success"><?= number_format($totalSpent, 0, ',', '.') ?>₫</h3>
                                            <small class="text-muted">Tổng chi tiêu</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header bg-warning">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-cogs me-2"></i>Thao Tác
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <form action="/admin/users/update/<?= $user->id ?>" method="POST" class="mb-2">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <label class="form-label fw-bold">Thay đổi vai trò:</label>
                                        <select name="role" class="form-select mb-2" onchange="this.form.submit()">
                                            <option value="customer" <?= $user->role === 'customer' ? 'selected' : '' ?>>Khách hàng</option>
                                            <option value="staff" <?= $user->role === 'staff' ? 'selected' : '' ?>>Nhân viên</option>
                                            <option value="admin" <?= $user->role === 'admin' ? 'selected' : '' ?>>Admin</option>  
                                        </select>
                                    </form>
                                    <form action="/admin/users/delete/<?= $user->id ?>" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?')">
                                            <i class="fas fa-trash me-2"></i>Xóa người dùng
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>Lịch sử đơn hàng
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($orders)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Mã đơn hàng</th>
                                            <th>Ngày đặt</th>
                                            <th>Tổng tiền</th>
                                            <th>Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td>#<?= $order->order_number ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($order->created_at)) ?></td>
                                            <td><?= number_format($order->total_amount, 0, ',', '.') ?>₫</td>
                                            <td>
                                                <span class="badge 
                                            <?= $order->status === 'pending' ? 'bg-warning' : '' ?>
                                            <?= $order->status === 'confirmed' ? 'bg-info' : '' ?>
                                            <?= $order->status === 'shipped' ? 'bg-primary' : '' ?>
                                            <?= $order->status === 'delivered' ? 'bg-success' : '' ?>
                                            <?= $order->status === 'cancelled' ? 'bg-danger' : '' ?>">
                                            <?= 
                                                $order->status === 'pending' ? 'Chờ xác nhận' :
                                                ($order->status === 'confirmed' ? 'Đã xác nhận' :
                                                ($order->status === 'shipped' ? 'Đang giao hàng' :
                                                ($order->status === 'delivered' ? 'Đã giao hàng' :
                                                ($order->status === 'cancelled' ? 'Đã hủy' : $order->status))))
                                            ?>
                                        </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                <h5>Chưa có đơn hàng nào</h5>
                                <p class="text-muted">Người dùng này chưa đặt đơn hàng nào.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>