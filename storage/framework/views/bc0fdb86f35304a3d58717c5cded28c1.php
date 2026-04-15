

<?php $__env->startSection('title', 'Danh sách sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-4">📦 Danh sách sản phẩm</h2>

<?php if($products->isEmpty()): ?>
    <div class="alert alert-info">Chưa có sản phẩm nào.</div>
<?php else: ?>
    <div class="row">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if($product->image): ?>
                        <img src="<?php echo e($product->image); ?>" class="card-img-top" alt="<?php echo e($product->name); ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-white fs-1">📷</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo e($product->name); ?></h5>
                        <p class="card-text text-muted"><?php echo e(Str::limit($product->description, 80)); ?></p>
                        <p class="card-text">
                            <strong class="text-danger fs-5"><?php echo e(number_format($product->price, 0, ',', '.')); ?> đ</strong>
                        </p>
                        <p class="card-text">
                            <small class="text-muted">Tồn kho: <?php echo e($product->stock); ?></small>
                        </p>
                    </div>
                    <div class="card-footer bg-white">
                        <?php if($product->stock > 0): ?>
                            <a href="<?php echo e(route('orders.create', $product->id)); ?>" class="btn btn-primary w-100">
                                🛒 Mua hàng
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled>Hết hàng</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/products/index.blade.php ENDPATH**/ ?>