<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::all();

        return response()->json([
            'success' => true,
            'message' => 'Orders Retrieved Successfully',
            'orders' => $orders,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer',
            'total_price' => 'required|numeric',
            'status' => 'required|string',
        ]);

        $order = Order::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Order Created Successfully',
            'order' => $order,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::find($id);
        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order Not Found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Single Order Retrieved Successfully',
            'order' => $order,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::find($id);
        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order Not Found',
            ], 404);
        }

        $validated = $request->validate([
            'product_id' => 'sometimes|exists:products,id',
            'quantity' => 'sometimes|integer',
            'total_price' => 'sometimes|numeric',
            'status' => 'sometimes|string',
        ]);

        $order->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Order Updated Successfully',
            'order' => $order,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::find($id);
        if (! $order) {
            return response()->json(['message' => 'Order Not Found'], 404);
        }
        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Order Deleted Successfully'], 200);
    }
}
