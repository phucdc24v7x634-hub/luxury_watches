<?php $this->layout('layouts/default', ['title' => 'Kết Quả Tìm Kiếm']) ?>

<?php $this->start('page') ?>
<div class="container mt-4">
    <h1 class="mb-4">Kết quả tìm kiếm</h1>
    
    <?php if (!empty($products)): ?>
        <div class="row">
            <?php foreach ($products as $product): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <?php if ($product->image): ?>
                            <img src="<?= asset($product->image) ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?= $this->e($product->name) ?>">
                        <?php else: ?>
                            <img src="<?= asset('images/default-watch.jpg') ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Default Watch">
                        <?php endif; ?>
                        
                        <div class="card-body">
                            <h5 class="card-title"><?= $this->e($product->name) ?></h5>
                            <?php if ($product->brand()->name ?? false): ?>
                                <p class="card-text text-muted"><?= $this->e($product->brand()->name) ?></p>
                            <?php endif; ?>
                            <?php if (isset($product->price)): ?>
                                <p class="card-text text-success fw-bold"><?= number_format($product->price, 0, ',', '.') ?>₫</p>
                            <?php endif; ?>
                            <?php if (isset($product->stock)): ?>
                                <p class="card-text"><small class="<?= $product->stock > 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= $product->stock > 0 ? 'Còn hàng' : 'Hết hàng' ?>
                                </small></p>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="/products/<?= $product->id ?>" class="btn btn-primary btn-sm w-100">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="empty-state">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h3>Không tìm thấy sản phẩm nào</h3>
                <p class="text-muted">Vui lòng thử lại với từ khóa khác</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.card {
    transition: transform 0.2s;
    border: 1px solid #e9ecef;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
.empty-state {
    color: #6c757d;
}
</style>
<?php $this->stop() ?>
