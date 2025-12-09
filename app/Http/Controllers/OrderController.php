<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
   // GET /api/orders
    public function index()
    {
        return Order::all();
    }

    // POST /api/orders
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string',
            'fabric_type' => 'required|string',
            'style' => 'required|string',
            'start_date' => 'required|date',
            'expected_pickup_date' => 'required|date',
            'cost_of_sewing' => 'required|numeric',
            'amount_charged' => 'required|numeric',
        ]);

        return Order::create($data);
    }

    // GET /api/orders/{id}
    public function show(Order $order)
    {
        return $order;
    }

    // PUT /api/orders/{id}
    public function update(Request $request, Order $order)
    {
        $order->update($request->all());
        return $order;
    }

    // DELETE /api/orders/{id}
    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(['message' => 'Order deleted']);
    }
}
