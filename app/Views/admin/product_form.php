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
                <h1 class="h3 mb-4"><?= isset($product) ? 'Sửa Sản Phẩm' : 'Thêm Sản Phẩm' ?></h1>

                <div class="card">
                    <div class="card-body">
                        <form action="<?= isset($product) ? "/admin/products/update/{$product->id}" : '/admin/products' ?>" 
                              method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label">Tên sản phẩm *</label>
                                        <input type="text" class="form-control" name="name" 
                                               value="<?= $product->name ?? '' ?>" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Mô tả</label>
                                        <textarea class="form-control" name="description" rows="4"><?= $product->description ?? '' ?></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Giá bán *</label>
                                                <input type="number" class="form-control" name="price" 
                                                       value="<?= $product->price ?? 0 ?>" min="0" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Giá gốc</label>
                                                <input type="number" class="form-control" name="original_price" 
                                                       value="<?= $product->original_price ?? 0 ?>" min="0">
                                            </div>
                                        </div>
                                    </div>

                                  <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Danh mục</label>
                                            <select class="form-select <?= isset($_SESSION['error_category']) ? 'is-invalid' : '' ?>" name="category_id">
                                                <option value="">Chọn danh mục</option>
                                                <?php foreach ($categories as $category): ?>
                                                <option value="<?= $category->id ?>" 
                                                        <?= (isset($product) && $product->category_id == $category->id) ? 'selected' : '' ?>>
                                                    <?= $category->name ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if(isset($_SESSION['error_category'])): ?>
                                            <div class="invalid-feedback">
                                                <?= $_SESSION['error_category']; unset($_SESSION['error_category']); ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        </div><div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Thương hiệu</label>
                                            <select class="form-select <?= isset($_SESSION['error_brand']) ? 'is-invalid' : '' ?>" name="brand_id">
                                                <option value="">Chọn thương hiệu</option>
                                                <?php foreach ($brands as $brand): ?>
                                                <option value="<?= $brand->id ?>" 
                                                        <?= (isset($product) && $product->brand_id == $brand->id) ? 'selected' : '' ?>>
                                                    <?= $brand->name ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if(isset($_SESSION['error_brand'])): ?>
                                                <div class="invalid-feedback">
                                                    <?= $_SESSION['error_brand']; unset($_SESSION['error_brand']); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Hình ảnh</label>
                                        <input type="file" class="form-control" name="image" accept="image/*">
                                        <?php if (isset($product) && $product->image): ?>
                                            <div class="mt-2">
                                                <img src="/<?= $product->image ?>" alt="Current image" style="max-width: 100px;">
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Mã sản phẩm</label>
                                        <input type="text" class="form-control" name="sku" 
                                               value="<?= $product->sku ?? '' ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Số lượng tồn kho</label>
                                        <input type="number" class="form-control" name="stock" 
                                               value="<?= $product->stock ?? 0 ?>" min="0">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Trạng thái</label>
                                        <select class="form-select" name="status">
                                            <option value="active" <?= (isset($product) && $product->status == 'active') ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= (isset($product) && $product->status == 'inactive') ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" name="featured" value="1" 
                                               <?= (isset($product) && $product->featured) ? 'checked' : '' ?>>
                                        <label class="form-check-label">Sản phẩm nổi bật</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/admin/products" class="btn btn-secondary">Quay lại</a>
                                <button type="submit" class="btn btn-primary">
                                    <?= isset($product) ? 'Cập nhật' : 'Thêm' ?> Sản Phẩm
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>