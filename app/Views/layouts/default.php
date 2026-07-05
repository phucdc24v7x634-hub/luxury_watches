<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->e($title ?? 'Luxury Watches') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
    
    <?= $this->section('page_specific_css') ?>
</head>
<body>
    <?php
        use App\Models\Cart;
        $cart_count = 0;
        if (auth()) { 
            $cart_count = Cart::getCartItemsCount(); 
        }
        ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-clock me-2"></i>
                Luxury Watches
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Trang Chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/products">Sản Phẩm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about">Về Chúng Tôi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Liên Hệ</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if (auth()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>
                                <?= $this->e(auth()->full_name ?: auth()->username) ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/profile"><i class="fas fa-user me-2"></i>Hồ sơ</a></li>
                                <li><a class="dropdown-item" href="/orders"><i class="fas fa-history me-2"></i>Đơn hàng</a></li>
                               <?php if (\App\Middleware\Auth::isAdminOrStaff()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/admin"><i class="fas fa-cog me-2"></i>Quản trị</a></li>
                            <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="/logout" method="POST" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/login">Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/register">Đăng ký</a>
                        </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="/cart">
                            <i class="fas fa-shopping-cart"></i>
                            Giỏ hàng
                           <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $cart_count ?>
                        </span>
                        </a>
                    </li>
                </ul>
                
                <form class="d-flex ms-2" action="/search" method="GET">
                    <input class="form-control me-2" type="search" name="q" placeholder="Tìm kiếm..." aria-label="Search">
                    <button class="btn btn-outline-light" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container mt-5 pt-4">
        <?php if ($success = session_get_once('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                <?= $this->e($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($error = session_get_once('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <?= $this->e($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($errors = session_get_once('errors')): ?>
            <?php if (is_array($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <?= $this->e($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <?= $this->e($errors) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?= $this->section('page') ?>
    </main>

    <footer class="bg-dark text-light mt-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-md-4">
                    <h5>Luxury Watches</h5>
                    <p>Chuyên cung cấp các mẫu đồng hồ cao cấp chính hãng với chất lượng và dịch vụ tốt nhất.</p>
                </div>
                <div class="col-md-2">
                    <h5>Liên Kết</h5>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-light">Trang Chủ</a></li>
                        <li><a href="/products" class="text-light">Sản Phẩm</a></li>
                        <li><a href="/about" class="text-light">Về Chúng Tôi</a></li>
                        <li><a href="/contact" class="text-light">Liên Hệ</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Chính Sách</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light">Bảo Hành</a></li>
                        <li><a href="#" class="text-light">Đổi Trả</a></li>
                        <li><a href="#" class="text-light">Vận Chuyển</a></li>
                        <li><a href="#" class="text-light">Bảo mật thông tin</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Liên Hệ</h5>
                    <p>
                        <i class="fas fa-map-marker-alt me-2"></i>Xã Thạnh Phú, Vĩnh Long<br>
                        <i class="fas fa-phone me-2"></i>66669999<br>
                        <i class="fas fa-envelope me-2"></i>info@luxurywatches.com
                    </p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2025 Luxury Watches</p>
            </div>
        </div>
    </footer>

   
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="<?= asset('js/main.js') ?>"></script>
    
    <?= $this->section('page_specific_js') ?>
</body>
</html>