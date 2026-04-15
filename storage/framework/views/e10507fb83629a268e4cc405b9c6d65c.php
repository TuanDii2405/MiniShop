

<?php $__env->startSection('title', 'Danh sách đơn hàng'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-4">📋 Danh sách đơn hàng</h2>

<?php if($orders->isEmpty()): ?>
    <div class="alert alert-info">
        Chưa có đơn hàng nào.
        <a href="<?php echo e(route('products.index')); ?>">Mua hàng ngay!</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Sản phẩm</th>
                    <th>Khách hàng</th>
                    <th>Số lượng</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($order->product->name ?? 'N/A'); ?></td>
                        <td><?php echo e($order->customer_name); ?></td>
                        <td><?php echo e($order->quantity); ?></td>
                        <td class="text-danger fw-bold"><?php echo e(number_format($order->total_price, 0, ',', '.')); ?> đ</td>
                        <td>
                            <?php if($order->status == 'pending'): ?>
                                <span class="badge bg-warning text-dark">Chờ xử lý</span>
                            <?php elseif($order->status == 'completed'): ?>
                                <span class="badge bg-success">Hoàn thành</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo e($order->status); ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                        <td>
                            <form action="<?php echo e(route('orders.destroy', $order->id)); ?>" method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa đơn hàng này?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm">
                                    🗑 Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/orders/index.blade.php ENDPATH**/ ?>