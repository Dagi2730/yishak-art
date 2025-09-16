<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class PriceRequestController extends Controller
{
    // Convert a price-request order to a pending payable order
    public function convertToOrder($id)
    {
        $order = Order::where('status', 'price-request')->findOrFail($id);

        // Recalculate total from provided items using minPrice/basePrice if needed
        $totalAmount = collect($order->items)->sum(function ($item) {
            return (data_get($item, 'basePrice') ?? data_get($item, 'minPrice') ?? 0) * (data_get($item, 'quantity') ?? 1);
        });

        $order->total_amount = $totalAmount;
        $order->status = 'pending';
        $order->save();

        return response()->json([
            'message' => 'Price request converted to order successfully',
            'order' => $order
        ]);
    }
}
