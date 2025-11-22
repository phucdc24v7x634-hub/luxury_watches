<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="row">
    <div class="col-12">
        <h1 class="h2 mb-4">Lịch Sử Đơn Hàng</h1>
    </div>
</div>

<?php if (count($orders) === 0): ?>
<div class="text-center py-5">
    <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
    <h3>Bạn chưa có đơn hàng nào</h3>
    <p class="text-muted mb-4">Hãy bắt đầu mua sắm và tận hưởng những ưu đãi từ chúng tôi!</p>
    <a href="/products" class="btn btn-primary btn-lg">Mua Sắm Ngay</a>
</div>
<?php else: ?>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thanh toán</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <strong><?= $order->order_number ?></strong>
                        </td>
                        <td><?= date('d/m/Y', strtotime($order->created_at)) ?></td>
                        <td><?= number_format($order->total_amount, 0, ',', '.') ?>₫</td>
                        <td>
                            <span class="badge bg-<?= 
                                $order->status === 'pending' ? 'warning' : 
                                ($order->status === 'confirmed' ? 'info' : 
                                ($order->status === 'shipped' ? 'primary' : 
                                ($order->status === 'delivered' ? 'success' : 'danger'))) 
                            ?>">
                                <?= $order->status === 'pending' ? 'Chờ xác nhận' : 
                                    ($order->status === 'confirmed' ? 'Đã xác nhận' : 
                                    ($order->status === 'shipped' ? 'Đang giao' : 
                                    ($order->status === 'delivered' ? 'Đã giao' : 'Đã hủy'))) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $order->payment_status === 'paid' ? 'success' : 'warning' ?>">
                                <?= $order->payment_status === 'paid' ? 'Đã thanh toán' : 'Chờ thanh toán' ?>
                            </span>
                        </td>
                        <td>
                            <a href="/orders/<?= $order->id ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>Xem
                            </a>
                            
                            <?php 
                            $cancellable = $order->status === 'pending' || $order->status === 'confirmed' || $order->status === 'shipped';
                            if ($cancellable): 
                            ?>
                                <form action="/orders/cancel/<?= $order->id ?>" method="POST" style="display: inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng #<?= $order->order_number ?> này?');">
                                        <i class="fas fa-times me-1"></i>Hủy
                                    </button>
                                </form>
                            <?php endif; ?>
                            <?php if ($order->status === 'cancelled' || $order->status === 'delivered'): ?>
                                <form action="/orders/delete/<?= $order->id ?>" method="POST" style="display: inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" 
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng #<?= $order->order_number ?> khỏi lịch sử? Thao tác này không thể hoàn tác!');">
                                        <i class="fas fa-trash me-1"></i>Xóa
                                    </button>
                                </form>
                            <?php endif; ?>

                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $this->stop() ?>