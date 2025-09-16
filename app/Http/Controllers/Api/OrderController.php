<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    /**
     * Store a new order or price request
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.title' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.selectedSize' => 'required|string',
            // basePrice is optional to allow price requests
            'items.*.basePrice' => 'nullable|numeric|min:0',
            'items.*.minPrice' => 'nullable|numeric|min:0',
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
            'shipping_address' => 'nullable|array',
            'contact_info' => 'nullable|array',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Calculate total amount using minPrice or basePrice
            $totalAmount = collect($request->items)->sum(function ($item) {
                return ($item['minPrice'] ?? $item['basePrice'] ?? 0) * $item['quantity'];
            });

            // Determine if this is a price request
            $status = $totalAmount == 0 ? 'price-request' : 'pending';

            // Create order record
            $order = Order::create([
                'user_id' => Auth::id() ?? null,
                'user_name' => $request->user_name,
                'user_email' => $request->user_email,
                'items' => $request->items,
                'total_amount' => $totalAmount,
                'status' => $status,
                'shipping_address' => $request->shipping_address,
                'contact_info' => $request->contact_info,
                'notes' => $request->notes
            ]);

            // Send email notification for price request only (best-effort)
            if ($status === 'price-request') {
                try {
                    Mail::raw(
                        "A new price request has been submitted by {$order->user_name} ({$order->user_email}).\n\n" .
                        "Details:\n" . json_encode($order->items, JSON_PRETTY_PRINT) .
                        "\nNotes: " . ($order->notes ?? 'None'),
                        function ($message) {
                            $message->to('yourshop@example.com')
                                    ->subject('New Price Request Submitted');
                        }
                    );
                } catch (\Throwable $mailException) {
                    // Mail not configured; continue without failing the request
                }
            }

            return response()->json([
                'message' => $status === 'price-request'
                    ? 'Price request submitted successfully!'
                    : 'Order created successfully!',
                'order' => $order,
                'order_id' => $order->id
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Order create failed: ' . $e->getMessage(), [
                'request' => $request->all(),
            ]);
            return response()->json([
                'message' => 'Failed to create order',
                'error' => app()->environment('local') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * List all orders
     */
    public function index(Request $request)
    {
        $query = Order::query()->orderBy('created_at', 'desc');

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $orders = $query->get();

        return response()->json([
            'orders' => $orders
        ]);
    }

    /**
     * Show a single order
     */
    public function show($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(['order' => $order]);
    }

    /**
     * Update order
     */
    public function update(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,accepted,completed,delivered,cancelled,price-request',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $order->update([
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        return response()->json(['message' => 'Order updated successfully!', 'order' => $order]);
    }

    /**
     * Delete order
     */
    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->delete();

        return response()->json(['message' => 'Order deleted successfully!']);
    }
}
