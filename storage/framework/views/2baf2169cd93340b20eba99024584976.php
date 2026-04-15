<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cửa hàng Online - Mua sắm điện tử, điện thoại, laptop chính hãng giá tốt">
    <title><?php echo $__env->yieldContent('title', 'Cửa hàng Online'); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #e21a1a;
            --primary-dark: #b71515;
            --primary-light: #ff4444;
            --secondary: #1a1a2e;
            --accent: #ff6b35;
            --bg-light: #f5f5fa;
            --bg-card: #ffffff;
            --text-primary: #1a1a2e;
            --text-secondary: #6c757d;
            --text-muted: #adb5bd;
            --border-color: #e8e8e8;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 40px rgba(0,0,0,0.12);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            background: var(--secondary);
            color: rgba(255,255,255,0.7);
            font-size: 0.8rem;
            padding: 6px 0;
        }
        .top-bar a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: var(--transition);
        }
        .top-bar a:hover {
            color: #fff;
        }

        /* ===== NAVBAR ===== */
        .main-navbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 0;
            box-shadow: 0 4px 20px rgba(226, 26, 26, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .main-navbar .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: #fff !important;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 0;
        }
        .main-navbar .navbar-brand i {
            font-size: 1.8rem;
        }
        .main-navbar .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            padding: 16px 20px !important;
            transition: var(--transition);
            position: relative;
            font-size: 0.95rem;
        }
        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,0.15);
        }
        .main-navbar .nav-link i {
            margin-right: 6px;
            font-size: 1.1rem;
        }
        .nav-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: var(--accent);
            color: #fff;
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 20px;
            font-weight: 700;
        }

        /* ===== SEARCH BAR ===== */
        .search-bar {
            position: relative;
            max-width: 500px;
            flex: 1;
            margin: 0 30px;
        }
        .search-bar input {
            width: 100%;
            border: none;
            border-radius: 8px;
            padding: 10px 45px 10px 18px;
            font-size: 0.9rem;
            background: rgba(255,255,255,0.95);
            transition: var(--transition);
        }
        .search-bar input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255,255,255,0.3);
        }
        .search-bar button {
            position: absolute;
            right: 4px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: var(--primary-dark);
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }
        .search-bar button:hover {
            background: var(--primary);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            padding: 30px 0 60px;
        }

        /* ===== ALERTS ===== */
        .alert-custom-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border: none;
            border-left: 4px solid #28a745;
            border-radius: var(--radius-sm);
            padding: 16px 20px;
            font-weight: 500;
            box-shadow: var(--shadow-sm);
            animation: slideDown 0.4s ease;
        }
        .alert-custom-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            border: none;
            border-left: 4px solid #dc3545;
            border-radius: var(--radius-sm);
            padding: 16px 20px;
            font-weight: 500;
            box-shadow: var(--shadow-sm);
            animation: slideDown 0.4s ease;
        }

        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* ===== FOOTER ===== */
        .site-footer {
            background: var(--secondary);
            color: rgba(255,255,255,0.8);
            padding: 50px 0 0;
            margin-top: auto;
        }
        .site-footer h6 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .site-footer ul {
            list-style: none;
            padding: 0;
        }
        .site-footer ul li {
            margin-bottom: 10px;
        }
        .site-footer ul li a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: var(--transition);
            font-size: 0.9rem;
        }
        .site-footer ul li a:hover {
            color: #fff;
            padding-left: 5px;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 20px 0;
            margin-top: 40px;
            text-align: center;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.4);
        }
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.7);
            margin-right: 10px;
            transition: var(--transition);
            font-size: 1.1rem;
        }
        .social-icons a:hover {
            background: var(--primary);
            color: #fff;
            transform: translateY(-3px);
        }

        /* ===== UTILITIES ===== */
        .page-header {
            margin-bottom: 30px;
        }
        .page-header h2 {
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .page-header h2 i {
            color: var(--primary);
            font-size: 1.6rem;
        }

        .btn {
            font-weight: 600;
            border-radius: var(--radius-sm);
            padding: 10px 24px;
            transition: var(--transition);
            font-size: 0.9rem;
        }
        .btn:active {
            transform: scale(0.97);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            box-shadow: 0 4px 15px rgba(226, 26, 26, 0.35);
            transform: translateY(-1px);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #218838, #1baa80);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.35);
            transform: translateY(-1px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #e74c5e);
            border: none;
        }
        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333, #d63850);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.35);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        @media (max-width: 768px) {
            .search-bar {
                margin: 10px 0;
                max-width: 100%;
            }
            .main-content {
                padding: 20px 0 40px;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Top bar -->
    <div class="top-bar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-geo-alt-fill me-1"></i> Hồ Chí Minh
                <span class="mx-2">|</span>
                <i class="bi bi-telephone-fill me-1"></i> Hotline: <a href="#">1800 6789</a>
            </div>
            <div>
                <a href="#" class="me-3"><i class="bi bi-question-circle me-1"></i>Trợ giúp</a>
                <a href="#"><i class="bi bi-person-circle me-1"></i>Tài khoản</a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="main-navbar navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('products.index')); ?>">
                <i class="bi bi-shop"></i>
                ShopOnline
            </a>

            <!-- Search bar -->
            <div class="search-bar d-none d-lg-block">
                <input type="text" placeholder="Tìm kiếm sản phẩm...">
                <button type="button"><i class="bi bi-search"></i></button>
            </div>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <i class="bi bi-list text-white fs-4"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="mainNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>"
                           href="<?php echo e(route('products.index')); ?>">
                            <i class="bi bi-grid-3x3-gap-fill"></i>Sản phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('orders.*') ? 'active' : ''); ?>"
                           href="<?php echo e(route('orders.index')); ?>">
                            <i class="bi bi-receipt"></i>Đơn hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-cart3"></i>Giỏ hàng
                            <span class="nav-badge">0</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            
            <?php if(session('success')): ?>
                <div class="alert alert-custom-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            
            <?php if($errors->any()): ?>
                <div class="alert alert-custom-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h6><i class="bi bi-shop me-2"></i>ShopOnline</h6>
                    <p style="font-size: 0.9rem; color: rgba(255,255,255,0.5); line-height: 1.8;">
                        Cửa hàng trực tuyến chuyên cung cấp các sản phẩm công nghệ chính hãng
                        với giá tốt nhất thị trường.
                    </p>
                    <div class="social-icons">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                        <a href="#"><i class="bi bi-tiktok"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6>Hỗ trợ</h6>
                    <ul>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Chính sách bảo hành</a></li>
                        <li><a href="#">Giao hàng</a></li>
                        <li><a href="#">Thanh toán</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6>Về chúng tôi</h6>
                    <ul>
                        <li><a href="#">Giới thiệu</a></li>
                        <li><a href="#">Tuyển dụng</a></li>
                        <li><a href="#">Liên hệ hợp tác</a></li>
                        <li><a href="#">Tin tức</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6>Liên hệ</h6>
                    <ul>
                        <li><i class="bi bi-geo-alt me-2"></i>123 Nguyễn Văn Linh, TP.HCM</li>
                        <li><a href="#"><i class="bi bi-telephone me-2"></i>1800 6789 (miễn phí)</a></li>
                        <li><a href="#"><i class="bi bi-envelope me-2"></i>support@shoponline.vn</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">&copy; 2026 ShopOnline - Laravel REST API Project | All Rights Reserved</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Admin\Documents\GitHub\Laravel-rest-api\resources\views/layouts/app.blade.php ENDPATH**/ ?>