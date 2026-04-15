<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    /**
     * API: Lấy danh sách đơn hàng
     */
    public function index(): JsonResponse
    {
        $orders = Order::with('product')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data'    => $orders,
        ]);
    }

    /**
     * API: Thêm đơn hàng (mua hàng)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'quantity'      => 'required|integer|min:1',
        ]);

        try {
            $order = $this->orderService->createOrder($validated);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đặt hàng thành công!',
            'data'    => $order->load('product'),
        ], 201);
    }

    /**
     * API: Xóa đơn hàng
     */
    public function destroy(Order $order): JsonResponse
    {
        $this->orderService->deleteOrder($order);

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa đơn hàng thành công!',
        ]);
    }
}
