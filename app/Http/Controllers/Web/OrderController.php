<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    /**
     * Hiển thị danh sách đơn hàng
     */
    public function index(): View
    {
        $orders = Order::with('product')->orderBy('created_at', 'desc')->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Hiển thị form mua hàng (thêm đơn hàng)
     */
    public function create(Product $product): View
    {
        return view('orders.create', compact('product'));
    }

    /**
     * Xử lý thêm đơn hàng (mua hàng)
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'quantity'      => 'required|integer|min:1',
        ]);

        try {
            $this->orderService->createOrder($validated);
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('orders.index')->with('success', 'Đặt hàng thành công!');
    }

    /**
     * Xóa đơn hàng
     */
    public function destroy(Order $order): RedirectResponse
    {
        $this->orderService->deleteOrder($order);

        return redirect()->route('orders.index')->with('success', 'Đã xóa đơn hàng thành công!');
    }
}
