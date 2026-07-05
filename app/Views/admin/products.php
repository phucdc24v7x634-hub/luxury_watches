<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 col-lg-2 col-xl-2 bg-dark text-white vh-100">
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
        <div class="col-md-10 col-lg-10 col-xl-10">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">Quản lý sản phẩm</h1>
                    <a href="/admin/products/create" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Thêm sản phẩm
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
                                <table class="table table-striped table-hover align-middle text-center">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Ảnh</th>
                                            <th>Mã SP</th>
                                            <th>Tên SP</th>
                                            <th>Danh mục</th>
                                            <th>Hiệu</th>
                                            <th>Giá</th>
                                            <th>Kho</th>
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
                                            <td><span class="badge bg-info"><?= $product->sku ?></span></td>
                                            <td><strong><?= $product->name ?></strong></td>
                                            <td><?php $categoryName = 'Không có';
                                            foreach ($categories as $category) {
                                                    if ($category->id == $product->category_id) {
                                                        $categoryName = $category->name;
                                                        break;}}?>
                                                <span class="badge bg-secondary"><?= $categoryName ?></span>
                                            </td>
                                            <td>
                                                <?php $brandName = 'Không có';
                                                foreach ($brands as $brand) {
                                                    if ($brand->id == $product->brand_id) {
                                                        $brandName = $brand->name;
                                                        break;}}?>
                                                <span class="badge bg-info"><?= $brandName ?></span>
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
                                           <td><div class="d-flex justify-content-center gap-1">
                                            <a href="/admin/products/edit/<?= $product->id ?>"class="btn btn-outline-warning btn-sm d-flex align-items-center justify-content-center"style="width:36px;height:31px;">
                                            <i class="fas fa-edit"></i></a>
                                        <form action="/admin/products/delete/<?= $product->id ?>" method="POST" class="m-0">
                                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                                    <button type="submit"
                                                            class="btn btn-outline-danger btn-sm d-flex align-items-center justify-content-center"
                                                            style="width:36px;height:31px;"
                                                            onclick="return confirm('Xóa sản phẩm này?')">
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
                                <a href="/admin/products/create" class="btn btn-primary">Thêm sản phẩm đầu tiên</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>