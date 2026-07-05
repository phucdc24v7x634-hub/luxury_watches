<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Liên Hệ Với Chúng Tôi</h5>
            </div>
            <div class="card-body">
                <form action="/contact" method="POST">
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Họ và tên *</label>
                                <input type="text"
                                       class="form-control"
                                       name="name"
                                       required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email"
                                       class="form-control"
                                       name="email"
                                       required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel"
                               class="form-control"
                               name="phone">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tiêu đề *</label>
                        <input type="text"
                               class="form-control"
                               name="subject"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nội dung *</label>
                        <textarea class="form-control"
                                  name="message"
                                  rows="5"
                                  required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Gửi Liên Hệ
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Thông Tin Liên Hệ</h5>
            </div>

            <div class="card-body">
                <div class="mb-4">
                    <h6>
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                        Địa Chỉ
                    </h6>
                    <p class="text-muted">
                        Xã Thạnh Phú, Vĩnh Long
                    </p>
                </div>

                <div class="mb-4">
                    <h6>
                        <i class="fas fa-phone text-primary me-2"></i>
                        Điện Thoại
                    </h6>
                    <p class="text-muted">
                        66669999
                    </p>
                </div>

                <div class="mb-4">
                    <h6>
                        <i class="fas fa-envelope text-primary me-2"></i>
                        Email
                    </h6>
                    <p class="text-muted">
                        info@luxurywatches.com
                    </p>
                </div>

                <div class="mb-4">
                    <h6>
                        <i class="fas fa-clock text-primary me-2"></i>
                        Giờ Làm Việc
                    </h6>
                    <p class="text-muted">
                        Thứ 2 - Thứ 6: 8:00 - 18:00<br>
                        Thứ 7: 8:00 - 12:00<br>
                        Chủ nhật: Nghỉ
                    </p>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body text-center">
                <h6 class="mb-3">
                    Kết Nối Với Chúng Tôi
                </h6>

                <div class="d-flex justify-content-center gap-3">
                    <a href="#" class="text-primary">
                        <i class="fab fa-facebook fa-2x"></i>
                    </a>

                    <a href="#" class="text-info">
                        <i class="fab fa-twitter fa-2x"></i>
                    </a>

                    <a href="#" class="text-danger">
                        <i class="fab fa-instagram fa-2x"></i>
                    </a>

                    <a href="#" class="text-success">
                        <i class="fas fa-comment fa-2x"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body p-0">
                <iframe
                    src="https://www.google.com/maps?q=9.949735,106.519490&z=18&output=embed"
                    width="100%"
                    height="250"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>