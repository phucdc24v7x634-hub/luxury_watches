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
                        <a href="/admin/products" class="nav-link active">
                            <i class="fas fa-box me-2"></i>Sản Phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/orders" class="nav-link text-white">
                            <i class="fas fa-shopping-bag me-2"></i>Đơn Hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/users" class="nav-link text-white">
                            <i class="fas fa-users me-2"></i>Người Dùng
                        </a>
                    </li>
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
                    <h1 class="h3 mb-0">Quản Lý Sản Phẩm</h1>
                    <a href="/admin/products/create" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Thêm Sản Phẩm
                    </a>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $_SESSION['success'] ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <?php if (!empty($products)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Hình ảnh</th>
                                            <th>Tên sản phẩm</th>
                                            <th>Giá</th>
                                            <th>Tồn kho</th>
                                            <th>Trạng thái</th>
                                            <th>Nổi bật</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?= $product->id ?></td>
                                            <td>
                                                <img src="/<?= $product->image ?: 'images/default-watch.jpg' ?>" 
                                                     alt="<?= $product->name ?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                                            </td>
                                            <td>
                                                <strong><?= $product->name ?></strong>
                                                <br>
                                                <small class="text-muted">Mã sản phẩm: <?= $product->sku ?></small>
                                            </td>
                                            <td><?= number_format($product->price, 0, ',', '.') ?>₫</td>
                                            <td>
                                                <span class="badge bg-<?= $product->stock > 0 ? 'success' : 'danger' ?>">
                                                    <?= $product->stock ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $product->status === 'active' ? 'success' : 'secondary' ?>">
                                                    <?= $product->status === 'active' ? 'Đang hiển thị' : 'Đang ẩn' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($product->featured): ?>
                                                    <i class="fas fa-star text-warning"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="/products/<?= $product->id ?>" class="btn btn-outline-primary" target="_blank">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="/admin/products/edit/<?= $product->id ?>" class="btn btn-outline-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="/admin/products/delete/<?= $product->id ?>" method="POST" class="d-inline">
                                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Xóa sản phẩm này?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <h4>Chưa có sản phẩm nào</h4>
                                <p class="text-muted">Hãy thêm sản phẩm mới để bắt đầu kinh doanh.</p>
                                <a href="/admin/products/create" class="btn btn-primary">Thêm Sản Phẩm Đầu Tiên</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>