<?php $__env->startSection('title', 'Mua hàng - ' . $product->name . ' | ShopOnline'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .checkout-container {
        animation: fadeInUp 0.5s ease;
    }

    /* ===== BREADCRUMB ===== */
    .breadcrumb-nav {
        background: var(--bg-card);
        padding: 14px 20px;
        border-radius: var(--radius-sm);
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }
    .breadcrumb-nav a {
        color: var(--text-secondary);
        text-decoration: none;
        font-size: 0.88rem;
        transition: var(--transition);
    }
    .breadcrumb-nav a:hover {
        color: var(--primary);
    }
    .breadcrumb-nav span {
        color: var(--text-muted);
        margin: 0 8px;
        font-size: 0.8rem;
    }
    .breadcrumb-nav .current {
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.88rem;
    }

    /* ===== PRODUCT DETAIL ===== */
    .product-detail-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    .product-image-section {
        background: linear-gradient(180deg, #fafafa, #f0f0f0);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px;
        min-height: 350px;
    }
    .product-image-section img {
        max-height: 280px;
        max-width: 100%;
        object-fit: contain;
        transition: var(--transition);
    }
    .product-image-section img:hover {
        transform: scale(1.05);
    }
    .product-image-section .no-image-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        color: var(--text-muted);
    }
    .product-image-section .no-image-placeholder i {
        font-size: 5rem;
    }

    .product-detail-info {
        padding: 35px 40px;
    }
    .product-detail-info h1 {
        font-weight: 800;
        font-size: 1.6rem;
        color: var(--text-primary);
        margin-bottom: 12px;
        line-height: 1.4;
    }
    .product-detail-desc {
        color: var(--text-secondary);
        font-size: 0.95rem;
        margin-bottom: 20px;
        line-height: 1.7;
    }

    .price-section {
        background: linear-gradient(135deg, #fff5f5, #ffe8e8);
        border-radius: var(--radius-sm);
        padding: 20px 24px;
        margin-bottom: 24px;
        border: 1px solid rgba(226, 26, 26, 0.1);
    }
    .price-current {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1;
    }
    .price-note {
        font-size: 0.82rem;
        color: var(--text-secondary);
        margin-top: 6px;
    }

    .stock-info {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        font-size: 0.9rem;
    }
    .stock-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.82rem;
    }
    .stock-in {
        background: #d4edda;
        color: #155724;
    }
    .stock-low {
        background: #fff3cd;
        color: #856404;
    }

    /* ===== ORDER FORM ===== */
    .order-form-section {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        padding: 30px 35px;
        margin-top: 24px;
        box-shadow: var(--shadow-md);
    }
    .order-form-section h3 {
        font-weight: 700;
        font-size: 1.15rem;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid var(--bg-light);
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--text-primary);
    }
    .order-form-section h3 i {
        color: var(--primary);
        font-size: 1.3rem;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--text-primary);
        margin-bottom: 8px;
    }
    .form-label .required {
        color: var(--primary);
    }
    .form-control {
        border: 2px solid var(--border-color);
        border-radius: var(--radius-sm);
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: var(--transition);
    }
    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(226, 26, 26, 0.1);
    }
    .form-control::placeholder {
        color: var(--text-muted);
    }

    /* Quantity control */
    .quantity-control {
        display: flex;
        align-items: center;
        gap: 0;
        max-width: 180px;
    }
    .quantity-control .qty-btn {
        width: 44px;
        height: 44px;
        border: 2px solid var(--border-color);
        background: var(--bg-light);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        font-size: 1.2rem;
        color: var(--text-primary);
    }
    .quantity-control .qty-btn:first-child {
        border-radius: var(--radius-sm) 0 0 var(--radius-sm);
    }
    .quantity-control .qty-btn:last-child {
        border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
    }
    .quantity-control .qty-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .quantity-control input {
        width: 70px;
        height: 44px;
        border: 2px solid var(--border-color);
        border-left: none;
        border-right: none;
        text-align: center;
        font-size: 1rem;
        font-weight: 700;
        outline: none;
        border-radius: 0;
    }
    .quantity-control input:focus {
        border-color: var(--border-color);
        box-shadow: none;
    }

    /* Buttons */
    .action-buttons {
        display: flex;
        gap: 12px;
        margin-top: 28px;
    }
    .btn-confirm {
        flex: 1;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #fff;
        border: none;
        padding: 16px 30px;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: var(--transition);
        cursor: pointer;
    }
    .btn-confirm:hover {
        background: linear-gradient(135deg, var(--primary-dark), #8b0f0f);
        box-shadow: 0 6px 25px rgba(226, 26, 26, 0.4);
        transform: translateY(-2px);
    }
    .btn-back {
        background: var(--bg-light);
        color: var(--text-secondary);
        border: 2px solid var(--border-color);
        padding: 16px 28px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition);
        text-decoration: none;
    }
    .btn-back:hover {
        background: var(--border-color);
        color: var(--text-primary);
    }

    /* ===== PRODUCT FEATURES ===== */
    .product-features {
        display: flex;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .feature-tag {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: var(--bg-light);
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-secondary);
    }
    .feature-tag i {
        color: var(--primary);
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .product-detail-info {
            padding: 24px 20px;
        }
        .price-current {
            font-size: 1.5rem;
        }
        .order-form-section {
            padding: 20px;
        }
        .action-buttons {
            flex-direction: column;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="checkout-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb-nav">
        <a href="<?php echo e(route('products.index')); ?>"><i class="bi bi-house-fill"></i> Trang chủ</a>
        <span><i class="bi bi-chevron-right"></i></span>
        <a href="<?php echo e(route('products.index')); ?>">Sản phẩm</a>
        <span><i class="bi bi-chevron-right"></i></span>
        <span class="current"><?php echo e($product->name); ?></span>
    </div>

    <!-- Product detail + Order form -->
    <div class="row g-4">
        <!-- Left: Product Info -->
        <div class="col-lg-8">
            <div class="product-detail-card">
                <div class="row g-0">
                    <div class="col-md-5">
                        <div class="product-image-section">
                            <?php if($product->image): ?>
                                <img src="<?php echo e($product->image); ?>" alt="<?php echo e($product->name); ?>"
                                     onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'no-image-placeholder\'><i class=\'bi bi-image\' style=\'font-size:5rem\'></i><span><?php echo e($product->name); ?></span></div>';">
                            <?php else: ?>
                                <div class="no-image-placeholder">
                                    <i class="bi bi-image"></i>
                                    <span><?php echo e($product->name); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="product-detail-info">
                            <h1><?php echo e($product->name); ?></h1>
                            <p class="product-detail-desc"><?php echo e($product->description); ?></p>

                            <!-- Features -->
                            <div class="product-features">
                                <div class="feature-tag">
                                    <i class="bi bi-shield-check"></i> Chính hãng 100%
                                </div>
                                <div class="feature-tag">
                                    <i class="bi bi-truck"></i> Freeship
                                </div>
                                <div class="feature-tag">
                                    <i class="bi bi-arrow-counterclockwise"></i> Đổi trả 30 ngày
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="price-section">
                                <div class="price-current">
                                    <?php echo e(number_format($product->price, 0, ',', '.')); ?>₫
                                </div>
                                <div class="price-note">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Đã bao gồm VAT - Trả góp 0% lãi suất
                                </div>
                            </div>

                            <!-- Stock -->
                            <div class="stock-info">
                                <?php if($product->stock > 10): ?>
                                    <span class="stock-indicator stock-in">
                                        <i class="bi bi-check-circle-fill"></i> Còn hàng
                                    </span>
                                    <span class="text-muted" style="font-size: 0.85rem;">
                                        (Kho: <?php echo e($product->stock); ?> sản phẩm)
                                    </span>
                                <?php else: ?>
                                    <span class="stock-indicator stock-low">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Sắp hết hàng
                                    </span>
                                    <span class="text-muted" style="font-size: 0.85rem;">
                                        (Chỉ còn <?php echo e($product->stock); ?>)
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Order Form -->
        <div class="col-lg-4">
            <div class="order-form-section">
                <h3>
                    <i class="bi bi-bag-check-fill"></i>
                    Thông tin đặt hàng
                </h3>

                <form action="<?php echo e(route('orders.store')); ?>" method="POST" id="orderForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">

                    <div class="mb-4">
                        <label for="customer_name" class="form-label">
                            Họ và tên <span class="required">*</span>
                        </label>
                        <input type="text"
                               class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               id="customer_name"
                               name="customer_name"
                               value="<?php echo e(old('customer_name')); ?>"
                               placeholder="Nhập họ và tên của bạn"
                               required>
                        <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label for="quantity" class="form-label">
                            Số lượng <span class="required">*</span>
                        </label>
                        <div class="quantity-control">
                            <button type="button" class="qty-btn" onclick="changeQty(-1)">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="number"
                                   class="<?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   id="quantity"
                                   name="quantity"
                                   value="<?php echo e(old('quantity', 1)); ?>"
                                   min="1"
                                   max="<?php echo e($product->stock); ?>"
                                   required>
                            <button type="button" class="qty-btn" onclick="changeQty(1)">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                        <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger mt-2" style="font-size: 0.85rem;">
                                <i class="bi bi-exclamation-circle me-1"></i><?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Order summary -->
                    <div style="background: var(--bg-light); border-radius: var(--radius-sm); padding: 16px; margin-bottom: 20px;">
                        <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                            <span class="text-muted">Đơn giá:</span>
                            <span><?php echo e(number_format($product->price, 0, ',', '.')); ?>₫</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                            <span class="text-muted">Số lượng:</span>
                            <span id="displayQty">1</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                            <span class="text-muted">Phí vận chuyển:</span>
                            <span style="color: #28a745; font-weight: 600;">Miễn phí</span>
                        </div>
                        <hr style="margin: 12px 0; border-color: var(--border-color);">
                        <div class="d-flex justify-content-between">
                            <span style="font-weight: 700;">Tạm tính:</span>
                            <span id="totalPrice" style="font-weight: 800; color: var(--primary); font-size: 1.15rem;">
                                <?php echo e(number_format($product->price, 0, ',', '.')); ?>₫
                            </span>
                        </div>
                    </div>

                    <!-- Action buttons -->
                    <div class="action-buttons flex-column">
                        <button type="submit" class="btn-confirm">
                            <i class="bi bi-shield-fill-check"></i>
                            Đặt hàng ngay
                        </button>
                        <a href="<?php echo e(route('products.index')); ?>" class="btn-back justify-content-center">
                            <i class="bi bi-arrow-left"></i>
                            Tiếp tục mua sắm
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const price = <?php echo e($product->price); ?>;
    const maxStock = <?php echo e($product->stock); ?>;
    const qtyInput = document.getElementById('quantity');
    const displayQty = document.getElementById('displayQty');
    const totalPrice = document.getElementById('totalPrice');

    function formatCurrency(num) {
        return new Intl.NumberFormat('vi-VN').format(num) + '₫';
    }

    function updateTotal() {
        const qty = parseInt(qtyInput.value) || 1;
        displayQty.textContent = qty;
        totalPrice.textContent = formatCurrency(price * qty);
    }

    function changeQty(delta) {
        let val = parseInt(qtyInput.value) || 1;
        val += delta;
        if (val < 1) val = 1;
        if (val > maxStock) val = maxStock;
        qtyInput.value = val;
        updateTotal();
    }

    qtyInput.addEventListener('input', updateTotal);
    updateTotal();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Documents\GitHub\Laravel-rest-api\resources\views/orders/create.blade.php ENDPATH**/ ?>