<?php $this->layout('layouts/default', ['title' => $title]) ?>

<?php $this->start('page') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="text-center mb-0">Đăng nhập</h4>
            </div>
            <div class="card-body">
                <form action="/login" method="POST">
                    <?= csrf_field() ?>       
                    <div class="mb-3">
                    <label for="username" class="form-label">Tên đăng nhập</label>
                    <input type="text" class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>" 
                        id="username" name="username" value="<?= old('username') ?>" required>
                    <?php if (isset($errors['username'])): ?>
                    <div class="invalid-feedback"><?= $this->e($errors['username']) ?></div>
                    <?php endif; ?>
                </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" 
                               id="password" name="password" required>
                        <?php if (isset($errors['password'])): ?>
                        <div class="invalid-feedback"><?= $this->e($errors['password']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg">Đăng nhập</button>
                </form>

                <div class="text-center mt-3">
                    <p class="mb-0">Chưa có tài khoản? <a href="/register">Đăng ký ngay</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->stop() ?>