<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;

class OrderService
{
    /**
     * Tạo đơn hàng mới.
     *
     * @param  array{product_id: int, customer_name: string, quantity: int} $data
     * @return Order
     *
     * @throws \InvalidArgumentException Khi tồn kho không đủ
     */
    public function createOrder(array $data): Order
    {
        $product = Product::findOrFail($data['product_id']);

        // Kiểm tra tồn kho
        if ($product->stock < $data['quantity']) {
            throw new \InvalidArgumentException(
                'Số lượng tồn kho không đủ! Còn lại: ' . $product->stock
            );
        }

        // Tính tổng tiền & tạo đơn hàng
        $order = Order::create([
            'product_id'    => $product->id,
            'customer_name' => $data['customer_name'],
            'quantity'      => $data['quantity'],
            'total_price'   => $product->price * $data['quantity'],
            'status'        => 'pending',
        ]);

        // Giảm tồn kho
        $product->decrement('stock', $data['quantity']);

        return $order;
    }

    /**
     * Xóa đơn hàng và hoàn lại tồn kho.
     */
    public function deleteOrder(Order $order): void
    {
        // Hoàn lại tồn kho
        $order->product->increment('stock', $order->quantity);

        $order->delete();
    }
}
