<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Public Storefront: Place new order
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'customer_email' => 'nullable|email',
            'address' => 'required|string',
            'city' => 'required|string|max:150',
            'pincode' => 'required|string|max:20',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|string',
            'items.*.title' => 'required|string',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.item_type' => 'nullable|string',
            'items.*.author' => 'nullable|string',
            'items.*.cover' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += ($item['price'] * $item['quantity']);
            }

            $deliveryCharge = $subtotal >= 1000 ? 0.00 : 50.00; // Free delivery over ₹1000
            $totalAmount = $subtotal + $deliveryCharge;

            $orderNumber = 'MZH-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'],
                'pincode' => $validated['pincode'],
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $subtotal,
                'delivery_charge' => $deliveryCharge,
                'total_amount' => $totalAmount,
                'payment_method' => 'whatsapp',
                'payment_status' => 'pending',
                'order_status' => 'new',
            ]);

            foreach ($validated['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'item_type' => $item['item_type'] ?? 'book',
                    'item_id' => $item['item_id'],
                    'title' => $item['title'],
                    'author' => $item['author'] ?? null,
                    'cover' => $item['cover'] ?? null,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Order placed successfully',
                'data' => [
                    'order_number' => $order->order_number,
                    'total_amount' => $order->total_amount,
                    'customer_name' => $order->customer_name,
                    'whatsapp_ready' => true,
                ],
            ], 201);
        });
    }

    /**
     * Public Storefront: Track order status
     */
    public function trackOrder($orderNumber)
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();
        return response()->json(['status' => 'success', 'data' => $order]);
    }

    /**
     * Admin CMS: List all orders
     */
    public function index(Request $request)
    {
        $query = Order::with('items');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_phone', 'like', "%{$s}%");
            });
        }

        $orders = $query->orderBy('id', 'desc')->paginate(20);

        return response()->json([
            'status' => 'success',
            'data' => $orders->items(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    /**
     * Admin CMS: Get order details
     */
    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $order]);
    }

    /**
     * Admin CMS: Update status
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validated = $request->validate([
            'order_status' => 'required|in:new,confirmed,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed',
        ]);

        $order->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Order status updated',
            'data' => $order,
        ]);
    }

    /**
     * Admin CMS: Delete order
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return response()->json(['status' => 'success', 'message' => 'Order deleted']);
    }
}
