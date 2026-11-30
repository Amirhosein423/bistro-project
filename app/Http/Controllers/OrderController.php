<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'subject'   => 'required|max:255',
            'recipient' => 'required|max:255',
            'progress'  => 'sometimes|max:255',
        ]);

        $order = Order::create($data);
        $order->refresh();

        return response()->json([
            'message' => 'Order created successfully',
            'data'    => new OrderResource($order),
        ], 201);
    }

    public function show(Order $order)
    {
        return response()->json([
            'message' => 'Order has been fetched',
            'data'    => new OrderResource($order),
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'subject'   => 'sometimes|required|max:255',
            'recipient' => 'sometimes|required|max:255',
            'progress'  => 'sometimes|required|max:255',
        ]);

        $order->update($data);

        return response()->json([
            'message' => 'Order updated successfully',
            'data'    => new OrderResource($order),
        ]);
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->json([
            'message' => 'Order deleted successfully',
            'data'    => new OrderResource($order),
        ]);
    }
}
