<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="row">
    <div class="col-12">
        <h1 class="text-center mb-5">Về Luxury Watches</h1>
    </div>
</div>

<div class="row align-items-center mb-5">
    <div class="col-lg-6">
        <h2 class="mb-4">Câu Chuyện Của Chúng Tôi</h2>
        <p class="lead">Luxury Watches được thành lập với sứ mệnh mang đến những chiếc đồng hồ cao cấp chính hãng với chất lượng và dịch vụ tốt nhất.</p>
        <p>Với hơn 10 năm kinh nghiệm trong ngành đồng hồ, chúng tôi tự hào là đối tác phân phối chính thức của nhiều thương hiệu đồng hồ nổi tiếng thế giới.</p>
        <p>Mỗi chiếc đồng hồ được chúng tôi lựa chọn kỹ lưỡng không chỉ là một công cụ xem giờ, mà còn là một tác phẩm nghệ thuật, một biểu tượng của đẳng cấp và phong cách.</p>
    </div>
    <div class="col-lg-6">
        <img src="<?= asset('images/about-story.jpg') ?>" alt="Our Story" class="img-fluid rounded">
    </div>
</div>

<div class="row mb-5">
    <div class="col-12">
        <h2 class="text-center mb-4">Giá Trị Cốt Lõi</h2>
    </div>
    <div class="col-md-4 text-center mb-4">
        <i class="fas fa-gem fa-3x text-primary mb-3"></i>
        <h5>Chất Lượng</h5>
        <p class="text-muted">Cam kết 100% hàng chính hãng với chế độ bảo hành toàn diện</p>
    </div>
    <div class="col-md-4 text-center mb-4">
        <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
        <h5>Tin Cậy</h5>
        <p class="text-muted">Uy tín được xây dựng qua nhiều năm phục vụ khách hàng</p>
    </div>
    <div class="col-md-4 text-center mb-4">
        <i class="fas fa-heart fa-3x text-primary mb-3"></i>
        <h5>Đam Mê</h5>
        <p class="text-muted">Lan tỏa niềm đam mê đồng hồ đến với cộng đồng</p>
    </div>
</div>

<div class="row bg-light py-5 rounded">
    <div class="col-12 text-center">
        <h2 class="mb-4">Tại Sao Chọn Chúng Tôi?</h2>
    </div>
    <div class="col-md-3 text-center">
        <div class="counter h2 text-primary mb-2">100%</div>
        <p class="fw-bold">Hàng Chính Hãng</p>
    </div>
    <div class="col-md-3 text-center">
        <div class="counter h2 text-primary mb-2">5+</div>
        <p class="fw-bold">Năm Kinh Nghiệm</p>
    </div>
    <div class="col-md-3 text-center">
        <div class="counter h2 text-primary mb-2">10K+</div>
        <p class="fw-bold">Khách Hàng</p>
    </div>
    <div class="col-md-3 text-center">
        <div class="counter h2 text-primary mb-2">24/7</div>
        <p class="fw-bold">Hỗ Trợ</p>
    </div>
</div>
<?php $this->stop() ?>