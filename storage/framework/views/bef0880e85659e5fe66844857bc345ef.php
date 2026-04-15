<?php $__env->startSection('title', 'Danh sách sản phẩm - ShopOnline'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ===== HERO BANNER ===== */
    .hero-banner {
        background: linear-gradient(135deg, var(--primary) 0%, #ff6b35 50%, #ffcc02 100%);
        border-radius: var(--radius-lg);
        padding: 40px 50px;
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        animation: fadeInUp 0.6s ease;
    }
    .hero-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    .hero-banner::after {
        content: '';
        position: absolute;
        bottom: -30%;
        right: 20%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .hero-banner h1 {
        color: #fff;
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }
    .hero-banner p {
        color: rgba(255,255,255,0.9);
        font-size: 1.05rem;
        margin-bottom: 0;
        position: relative;
        z-index: 1;
    }
    .hero-stats {
        position: relative;
        z-index: 1;
        display: flex;
        gap: 30px;
        margin-top: 20px;
    }
    .hero-stat {
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        padding: 12px 24px;
        border-radius: var(--radius-sm);
        text-align: center;
    }
    .hero-stat strong {
        display: block;
        color: #fff;
        font-size: 1.5rem;
        font-weight: 800;
    }
    .hero-stat span {
        color: rgba(255,255,255,0.8);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* ===== PRODUCT CARD ===== */
    .product-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
        overflow: hidden;
        transition: var(--transition);
        height: 100%;
        display: flex;
        flex-direction: column;
        animation: fadeInUp 0.5s ease backwards;
    }
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-lg);
        border-color: transparent;
    }

    .product-card-img {
        position: relative;
        padding: 20px;
        background: linear-gradient(180deg, #fafafa, #f0f0f0);
        display: flex;
        align-items: center;
        justify-content: center;
        height: 220px;
        overflow: hidden;
    }
    .product-card-img img {
        max-height: 180px;
        max-width: 100%;
        object-fit: contain;
        transition: var(--transition);
    }
    .product-card:hover .product-card-img img {
        transform: scale(1.08);
    }
    .product-card-img .no-image {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        font-size: 3rem;
    }

    /* Badges */
    .product-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 2;
    }
    .badge-sale {
        background: var(--primary);
        color: #fff;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .badge-new {
        background: var(--accent);
        color: #fff;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-left: 4px;
    }
    .product-wishlist {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 36px;
        height: 36px;
        background: #fff;
        border: none;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        color: var(--text-muted);
        font-size: 1.1rem;
    }
    .product-wishlist:hover {
        color: var(--primary);
        transform: scale(1.1);
    }

    /* Card body */
    .product-card-body {
        padding: 18px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .product-card-body .product-name {
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-primary);
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.5;
        min-height: 2.8em;
        transition: var(--transition);
    }
    .product-card:hover .product-name {
        color: var(--primary);
    }
    .product-desc {
        font-size: 0.82rem;
        color: var(--text-secondary);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 12px;
        line-height: 1.5;
    }

    .product-price-row {
        margin-top: auto;
    }
    .product-price {
        font-weight: 800;
        font-size: 1.15rem;
        color: var(--primary);
    }
    .product-stock {
        font-size: 0.8rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
    }
    .product-stock .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .dot-green { background: #28a745; }
    .dot-red { background: #dc3545; }

    /* Rating */
    .product-rating {
        display: flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 10px;
    }
    .product-rating i {
        font-size: 0.8rem;
        color: #ffc107;
    }
    .product-rating span {
        font-size: 0.78rem;
        color: var(--text-secondary);
        margin-left: 4px;
    }

    /* Card footer */
    .product-card-footer {
        padding: 0 20px 20px;
    }
    .btn-buy {
        width: 100%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #fff;
        border: none;
        padding: 12px;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 0.9rem;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }
    .btn-buy:hover {
        background: linear-gradient(135deg, var(--primary-dark), #8b0f0f);
        box-shadow: 0 6px 20px rgba(226, 26, 26, 0.4);
        transform: translateY(-2px);
        color: #fff;
    }
    .btn-buy:active {
        transform: translateY(0);
    }
    .btn-soldout {
        width: 100%;
        background: #e9ecef;
        color: var(--text-secondary);
        border: none;
        padding: 12px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.9rem;
        cursor: not-allowed;
    }

    /* Animation delays */
    .product-card:nth-child(1) { animation-delay: 0.05s; }
    .product-card:nth-child(2) { animation-delay: 0.1s; }
    .product-card:nth-child(3) { animation-delay: 0.15s; }
    .product-card:nth-child(4) { animation-delay: 0.2s; }
    .product-card:nth-child(5) { animation-delay: 0.25s; }
    .product-card:nth-child(6) { animation-delay: 0.3s; }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
    }
    .empty-state i {
        font-size: 4rem;
        color: var(--text-muted);
        margin-bottom: 20px;
    }
    .empty-state h4 {
        color: var(--text-secondary);
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .hero-banner {
            padding: 25px 20px;
        }
        .hero-banner h1 {
            font-size: 1.4rem;
        }
        .hero-stats {
            gap: 12px;
        }
        .hero-stat {
            padding: 8px 16px;
        }
        .hero-stat strong {
            font-size: 1.2rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Banner -->
    <div class="hero-banner">
        <h1><i class="bi bi-lightning-charge-fill"></i> Deal Hot Hôm Nay</h1>
        <p>Sản phẩm công nghệ chính hãng - Giá tốt nhất thị trường</p>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong><?php echo e($products->count()); ?></strong>
                <span>Sản phẩm</span>
            </div>
            <div class="hero-stat">
                <strong><?php echo e($products->where('stock', '>', 0)->count()); ?></strong>
                <span>Còn hàng</span>
            </div>
            <div class="hero-stat">
                <strong>Free</strong>
                <span>Vận chuyển</span>
            </div>
        </div>
    </div>

    <!-- Section header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <h2>
            <i class="bi bi-grid-3x3-gap-fill"></i>
            Tất cả sản phẩm
        </h2>
        <span class="text-muted" style="font-size: 0.9rem;">
            Hiển thị <?php echo e($products->count()); ?> sản phẩm
        </span>
    </div>

    <?php if($products->isEmpty()): ?>
        <div class="empty-state">
            <i class="bi bi-box-seam"></i>
            <h4>Chưa có sản phẩm nào</h4>
            <p class="text-muted">Sản phẩm sẽ được cập nhật sớm!</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    <div class="product-card">
                        <!-- Image -->
                        <div class="product-card-img">
                            <div class="product-badge">
                                <?php if($product->stock > 0 && $product->stock <= 10): ?>
                                    <span class="badge-sale">Hot</span>
                                <?php endif; ?>
                            </div>
                            <button class="product-wishlist" title="Yêu thích">
                                <i class="bi bi-heart"></i>
                            </button>
                            <?php if($product->image): ?>
                                <img src="<?php echo e($product->image); ?>" alt="<?php echo e($product->name); ?>"
                                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'no-image\'><i class=\'bi bi-image\'></i><span style=\'font-size:0.9rem;color:#adb5bd;margin-top:8px\'><?php echo e($product->name); ?></span></div>';">
                            <?php else: ?>
                                <div class="no-image">
                                    <i class="bi bi-image"></i>
                                    <span style="font-size:0.9rem;color:#adb5bd;margin-top:8px"><?php echo e($product->name); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Body -->
                        <div class="product-card-body">
                            <div class="product-rating">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                                <span>(<?php echo e(rand(50, 500)); ?>)</span>
                            </div>
                            <h3 class="product-name"><?php echo e($product->name); ?></h3>
                            <p class="product-desc"><?php echo e($product->description); ?></p>
                            <div class="product-price-row">
                                <div class="product-price">
                                    <?php echo e(number_format($product->price, 0, ',', '.')); ?>₫
                                </div>
                                <div class="product-stock">
                                    <?php if($product->stock > 0): ?>
                                        <span class="dot dot-green"></span> Còn <?php echo e($product->stock); ?> sản phẩm
                                    <?php else: ?>
                                        <span class="dot dot-red"></span> Hết hàng
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="product-card-footer">
                            <?php if($product->stock > 0): ?>
                                <a href="<?php echo e(route('orders.create', $product->id)); ?>" class="btn-buy">
                                    <i class="bi bi-cart-plus-fill"></i>
                                    Mua ngay
                                </a>
                            <?php else: ?>
                                <button class="btn-soldout" disabled>
                                    <i class="bi bi-x-circle me-1"></i> Hết hàng
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Documents\GitHub\Laravel-rest-api\resources\views/products/index.blade.php ENDPATH**/ ?>