

<?php $__env->startSection('title', 'Mua hàng - ' . $product->name); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">🛒 Mua hàng</h4>
            </div>
            <div class="card-body">
                
                <div class="row mb-4">
                    <div class="col-md-4">
                        <?php if($product->image): ?>
                            <img src="<?php echo e($product->image); ?>" class="img-fluid rounded" alt="<?php echo e($product->name); ?>">
                        <?php else: ?>
                            <div class="bg-secondary d-flex align-items-center justify-content-center rounded" style="height: 150px;">
                                <span class="text-white fs-1">📷</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-8">
                        <h5><?php echo e($product->name); ?></h5>
                        <p class="text-muted"><?php echo e($product->description); ?></p>
                        <p><strong class="text-danger fs-5"><?php echo e(number_format($product->price, 0, ',', '.')); ?> đ</strong></p>
                        <p><small class="text-muted">Tồn kho: <?php echo e($product->stock); ?></small></p>
                    </div>
                </div>

                <hr>

                
                <form action="<?php echo e(route('orders.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">

                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Tên khách hàng <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               id="customer_name" name="customer_name" value="<?php echo e(old('customer_name')); ?>"
                               placeholder="Nhập tên khách hàng" required>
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

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Số lượng <span class="text-danger">*</span></label>
                        <input type="number" class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               id="quantity" name="quantity" value="<?php echo e(old('quantity', 1)); ?>"
                               min="1" max="<?php echo e($product->stock); ?>" required>
                        <?php $__errorArgs = ['quantity'];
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

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            ✅ Xác nhận mua hàng
                        </button>
                        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary">
                            ↩ Quay lại
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/orders/create.blade.php ENDPATH**/ ?>