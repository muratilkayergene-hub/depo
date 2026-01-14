<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(
            Order::query()
                ->with(['customer', 'items.product'])
                ->latest()
                ->paginate(15)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'order_number' => ['required', 'string', 'max:50'],
            'status' => ['required', 'string', 'max:30'],
            'ordered_at' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $order = DB::transaction(function () use ($data) {
            $totalAmount = collect($data['items'])->sum(function (array $item) {
                return $item['quantity'] * $item['unit_price'];
            });

            $order = Order::create([
                'customer_id' => $data['customer_id'],
                'order_number' => $data['order_number'],
                'status' => $data['status'],
                'ordered_at' => $data['ordered_at'],
                'total_amount' => $totalAmount,
            ]);

            foreach ($data['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return $order->load(['customer', 'items.product']);
        });

        return response()->json($order, 201);
    }

    public function show(Order $order)
    {
        return response()->json($order->load(['customer', 'items.product']));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['sometimes', 'string', 'max:30'],
        ]);

        $order->update($data);

        return response()->json($order->load(['customer', 'items.product']));
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->json(null, 204);
    }
}
