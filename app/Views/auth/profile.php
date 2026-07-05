<?php $this->layout('layouts/default', ['title' => $title]) ?>
<?php $this->start('page') ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }
        }, 3000);
    </script>
<?php endif; ?>

<?php if (!empty($errors) && is_string($errors)): ?>
    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
        <?= $errors ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }
        }, 3000);
    </script>
<?php endif; ?>

<div class="row">

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="avatar-placeholder bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                     style="width: 80px; height: 80px; font-size: 2rem;">
                    <i class="fas fa-user"></i>
                </div>
                <h4><?= $this->e($user->displayName()) ?></h4>
                <p class="text-muted"><?= $user->email ?></p>
                <span class="badge bg-<?=$user->role == 'admin' ? 'danger' :($user->role == 'staff' ? 'warning' : 'primary')?>">
                <?=$user->role == 'admin' ? 'Admin' :($user->role == 'staff' ? 'Nhân viên' : 'Khách hàng')?>
                </span>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <h6>Thống Kê</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span>Đơn hàng:</span>
                    <strong><?= count($user->orders()) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Đánh giá:</span>
                    <strong><?= count($user->reviews()) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Thành viên từ:</span>
                    <strong><?= date('d/m/Y', strtotime($user->created_at)) ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông Tin Cá Nhân</h5>
            </div>
            <div class="card-body">
                <form action="/profile" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tên đăng nhập</label>
                                <input type="text" class="form-control" value="<?= $this->e($user->username) ?>" disabled>
                                <small class="form-text text-muted">Tên đăng nhập không thể thay đổi</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?= $this->e($user->email) ?>" disabled>
                                <small class="form-text text-muted">Email không thể thay đổi</small>
                                <?php if (!empty($errors['email'])): ?>
                                    <small class="text-danger"><?= $errors['email'] ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" name="full_name" value="<?= $this->e($user->full_name) ?>">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control" name="phone" value="<?= $this->e($user->phone) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Địa chỉ</label>
                                <input type="text" class="form-control" name="address" value="<?= $this->e($user->address) ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
                </form>
            </div>
        </div>

        <?php $recentOrders = array_slice($user->orders(), 0, 3); ?>
        <?php if (!empty($recentOrders)): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Đơn hàng gần đây</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <?php foreach ($recentOrders as $order): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1"><?= $order->order_number ?></h6>
                            <small class="text-muted"><?= date('d/m/Y', strtotime($order->created_at)) ?></small>
                        </div>
                        <div class="text-end">
                            <div class="h6 mb-1"><?= number_format($order->total_amount, 0, ',', '.') ?>₫</div>
                            <span class="badge bg-<?= $order->status === 'delivered' ? 'success' : 'warning' ?>">
                                <?= $order->status === 'delivered' ? 'Đã giao' : 'Đang xử lý' ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-3">
                    <a href="/orders" class="btn btn-outline-primary">Xem tất cả đơn hàng</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $this->stop() ?>
