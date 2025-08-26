<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $items = $request->input('items');

        if (!$items || count($items) === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty'
            ], 400);
        }

        $ordersCreated = [];

        foreach ($items as $item) {
            $order = Order::create([
                'coffee_item_id' => $item['id'],   // map JS id
                'quantity' => $item['quantity'],
                'total_price' => $item['price'] * $item['quantity']
            ]);
            $ordersCreated[] = $order;
        }

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'orders' => $ordersCreated
        ]);
    }
}
