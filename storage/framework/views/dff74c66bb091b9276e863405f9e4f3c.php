<?php $__env->startSection('title', 'Quản lý đơn hàng - ShopOnline'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .orders-container {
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
    .breadcrumb-nav a:hover { color: var(--primary); }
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

    /* ===== STATS ROW ===== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }
    .stat-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: var(--transition);
        border: 1px solid var(--border-color);
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .stat-icon.blue { background: #e3f2fd; color: #1976d2; }
    .stat-icon.green { background: #e8f5e9; color: #2e7d32; }
    .stat-icon.orange { background: #fff3e0; color: #ef6c00; }
    .stat-icon.red { background: #ffebee; color: #c62828; }
    .stat-info strong {
        display: block;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.2;
    }
    .stat-info span {
        font-size: 0.82rem;
        color: var(--text-secondary);
    }

    /* ===== ORDERS TABLE ===== */
    .orders-table-card {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }
    .table-header {
        padding: 24px 28px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .table-header h3 {
        font-weight: 700;
        font-size: 1.15rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .table-header h3 i {
        color: var(--primary);
    }

    .orders-table {
        width: 100%;
        margin: 0;
    }
    .orders-table thead th {
        background: var(--bg-light);
        padding: 14px 20px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        border: none;
        white-space: nowrap;
    }
    .orders-table tbody td {
        padding: 18px 20px;
        border-bottom: 1px solid var(--border-color);
        vertical-align: middle;
        font-size: 0.9rem;
    }
    .orders-table tbody tr {
        transition: var(--transition);
    }
    .orders-table tbody tr:hover {
        background: rgba(226, 26, 26, 0.02);
    }
    .orders-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Order number */
    .order-number {
        font-weight: 700;
        color: var(--primary);
        font-size: 0.85rem;
    }

    /* Product info in table */
    .product-info-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .product-thumb {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        background: var(--bg-light);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .product-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 4px;
    }
    .product-thumb i {
        color: var(--text-muted);
        font-size: 1.2rem;
    }
    .product-info-text {
        font-weight: 600;
        color: var(--text-primary);
    }

    /* Customer name */
    .customer-name {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .customer-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    /* Price */
    .price-cell {
        font-weight: 800;
        color: var(--primary);
        white-space: nowrap;
    }

    /* Status badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-pending {
        background: #fff3cd;
        color: #856404;
    }
    .status-completed {
        background: #d4edda;
        color: #155724;
    }
    .status-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    /* Date */
    .date-cell {
        font-size: 0.84rem;
        color: var(--text-secondary);
    }
    .date-cell .time {
        display: block;
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-top: 2px;
    }

    /* Delete button */
    .btn-delete {
        background: none;
        border: 2px solid #f8d7da;
        color: #dc3545;
        padding: 8px 16px;
        border-radius: var(--radius-sm);
        font-size: 0.82rem;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }
    .btn-delete:hover {
        background: #dc3545;
        border-color: #dc3545;
        color: #fff;
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    /* Empty state */
    .empty-orders {
        text-align: center;
        padding: 80px 20px;
    }
    .empty-orders-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 24px;
        background: var(--bg-light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .empty-orders-icon i {
        font-size: 2.5rem;
        color: var(--text-muted);
    }
    .empty-orders h4 {
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }
    .empty-orders p {
        color: var(--text-secondary);
        margin-bottom: 24px;
    }

    /* ===== MOBILE CARDS ===== */
    .order-mobile-card {
        display: none;
    }

    @media (max-width: 992px) {
        .orders-table-wrapper { display: none; }
        .order-mobile-card { display: block; }

        .mobile-order-item {
            background: var(--bg-card);
            border-radius: var(--radius-md);
            padding: 20px;
            margin-bottom: 12px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }
        .mobile-order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        .mobile-order-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .mobile-order-field label {
            display: block;
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .mobile-order-field .value {
            font-weight: 600;
            font-size: 0.9rem;
        }
        .mobile-order-actions {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--border-color);
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="orders-container">
    <!-- Breadcrumb -->
    <div class="breadcrumb-nav">
        <a href="<?php echo e(route('products.index')); ?>"><i class="bi bi-house-fill"></i> Trang chủ</a>
        <span><i class="bi bi-chevron-right"></i></span>
        <span class="current">Đơn hàng của tôi</span>
    </div>

    <!-- Page header -->
    <div class="page-header">
        <h2>
            <i class="bi bi-receipt-cutoff"></i>
            Quản lý đơn hàng
        </h2>
    </div>

    <?php if($orders->isEmpty()): ?>
        <div class="orders-table-card">
            <div class="empty-orders">
                <div class="empty-orders-icon">
                    <i class="bi bi-bag-x"></i>
                </div>
                <h4>Chưa có đơn hàng nào</h4>
                <p>Bạn chưa đặt đơn hàng nào. Hãy khám phá sản phẩm và mua sắm ngay!</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary px-4">
                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>Khám phá sản phẩm
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Stats row -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-receipt"></i></div>
                <div class="stat-info">
                    <strong><?php echo e($orders->count()); ?></strong>
                    <span>Tổng đơn hàng</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="bi bi-clock-history"></i></div>
                <div class="stat-info">
                    <strong><?php echo e($orders->where('status', 'pending')->count()); ?></strong>
                    <span>Chờ xử lý</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
                <div class="stat-info">
                    <strong><?php echo e($orders->where('status', 'completed')->count()); ?></strong>
                    <span>Hoàn thành</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="bi bi-currency-dollar"></i></div>
                <div class="stat-info">
                    <strong><?php echo e(number_format($orders->sum('total_price'), 0, ',', '.')); ?>₫</strong>
                    <span>Tổng chi tiêu</span>
                </div>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="orders-table-card orders-table-wrapper">
            <div class="table-header">
                <h3><i class="bi bi-list-ul"></i> Danh sách đơn hàng</h3>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Mua thêm
                </a>
            </div>

            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Sản phẩm</th>
                        <th>Khách hàng</th>
                        <th style="text-align: center;">SL</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th style="text-align: center;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <span class="order-number">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></span>
                            </td>
                            <td>
                                <div class="product-info-cell">
                                    <div class="product-thumb">
                                        <?php if($order->product && $order->product->image): ?>
                                            <img src="<?php echo e($order->product->image); ?>" alt=""
                                                 onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\'bi bi-box-seam\' style=\'color:#adb5bd;font-size:1.2rem\'></i>';">
                                        <?php else: ?>
                                            <i class="bi bi-box-seam"></i>
                                        <?php endif; ?>
                                    </div>
                                    <span class="product-info-text">
                                        <?php echo e($order->product->name ?? 'N/A'); ?>

                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="customer-name">
                                    <div class="customer-avatar">
                                        <?php echo e(strtoupper(substr($order->customer_name, 0, 1))); ?>

                                    </div>
                                    <?php echo e($order->customer_name); ?>

                                </div>
                            </td>
                            <td style="text-align: center; font-weight: 600;">
                                <?php echo e($order->quantity); ?>

                            </td>
                            <td class="price-cell">
                                <?php echo e(number_format($order->total_price, 0, ',', '.')); ?>₫
                            </td>
                            <td>
                                <?php if($order->status == 'pending'): ?>
                                    <span class="status-badge status-pending">
                                        <i class="bi bi-clock"></i> Chờ xử lý
                                    </span>
                                <?php elseif($order->status == 'completed'): ?>
                                    <span class="status-badge status-completed">
                                        <i class="bi bi-check-circle-fill"></i> Hoàn thành
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge status-cancelled">
                                        <i class="bi bi-x-circle"></i> <?php echo e($order->status); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="date-cell">
                                <?php echo e($order->created_at->format('d/m/Y')); ?>

                                <span class="time"><?php echo e($order->created_at->format('H:i')); ?></span>
                            </td>
                            <td style="text-align: center;">
                                <form action="<?php echo e(route('orders.destroy', $order->id)); ?>" method="POST"
                                      onsubmit="return confirm('Bạn có chắc chắn muốn xóa đơn hàng #<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-delete">
                                        <i class="bi bi-trash3"></i> Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="order-mobile-card">
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="mobile-order-item">
                    <div class="mobile-order-header">
                        <span class="order-number">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></span>
                        <?php if($order->status == 'pending'): ?>
                            <span class="status-badge status-pending">
                                <i class="bi bi-clock"></i> Chờ xử lý
                            </span>
                        <?php elseif($order->status == 'completed'): ?>
                            <span class="status-badge status-completed">
                                <i class="bi bi-check-circle-fill"></i> Hoàn thành
                            </span>
                        <?php else: ?>
                            <span class="status-badge status-cancelled"><?php echo e($order->status); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="mobile-order-body">
                        <div class="mobile-order-field">
                            <label>Sản phẩm</label>
                            <div class="value"><?php echo e($order->product->name ?? 'N/A'); ?></div>
                        </div>
                        <div class="mobile-order-field">
                            <label>Khách hàng</label>
                            <div class="value"><?php echo e($order->customer_name); ?></div>
                        </div>
                        <div class="mobile-order-field">
                            <label>Số lượng</label>
                            <div class="value"><?php echo e($order->quantity); ?></div>
                        </div>
                        <div class="mobile-order-field">
                            <label>Tổng tiền</label>
                            <div class="value" style="color: var(--primary);">
                                <?php echo e(number_format($order->total_price, 0, ',', '.')); ?>₫
                            </div>
                        </div>
                    </div>
                    <div class="mobile-order-actions d-flex justify-content-between align-items-center">
                        <span class="date-cell"><?php echo e($order->created_at->format('d/m/Y H:i')); ?></span>
                        <form action="<?php echo e(route('orders.destroy', $order->id)); ?>" method="POST"
                              onsubmit="return confirm('Xóa đơn hàng này?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-delete">
                                <i class="bi bi-trash3"></i> Xóa
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\Documents\GitHub\Laravel-rest-api\resources\views/orders/index.blade.php ENDPATH**/ ?>