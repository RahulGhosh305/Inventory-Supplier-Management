<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Display all stocks
     */
    public function index()
    {
        $stocks = Stock::with('product')->get();

        return response()->json([
            'success' => true,
            'message' => 'Stocks retrieved successfully',
            'stocks' => $stocks,
        ]);
    }

    /**
     * Show stock for a single product
     */
    public function show($productId)
    {
        $stock = Stock::with('product')->where('product_id', $productId)->first();

        if (! $stock) {
            return response()->json(['message' => 'Stock Not Found'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Stock Retrieved Successfully',
            'stock' => $stock,
        ]);
    }

    /**
     * Update stock quantity
     * Auto create stock log
     */
    public function update(Request $request, $productId)
    {

        $request->validate([
            'quantity' => 'required|integer',
        ]);

        $newQuantity = $request->quantity;

        if ($newQuantity <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Stock quantity must be greater than zero',
            ], 422);
        }

        $product = Product::with('stock')->find($productId);

        if (! $product) {
            return response()->json(['message' => 'Product Not Found'], 404);
        }

        try {
            DB::transaction(function () use ($product, $newQuantity) {

                $oldQuantity = $product->stock ? $product->stock->quantity : 0;

                // Update or create stock
                if ($product->stock) {
                    $product->stock->update([
                        'quantity' => $newQuantity,
                    ]);
                } else {
                    Stock::create([
                        'product_id' => $product->id,
                        'quantity' => $newQuantity,
                    ]);
                }

                // Create stock log
                $difference = $newQuantity - $oldQuantity;

                if ($difference != 0) {
                    StockLog::create([
                        'product_id' => $product->id,
                        'quantity_change' => abs($difference),
                        'action' => $difference > 0 ? 'added' : 'removed',
                    ]);
                }
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error Occurred While Updating Stock',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Stock Updated Successfully',
            'stock' => $product->load('stock'),
        ]);
    }

    /**
     * Delete stock
     */
    public function destroy($productId)
    {
        $product = Product::with('stock')->find($productId);

        if (! $product || ! $product->stock) {
            return response()->json([
                'message' => 'Stock Not Found',
            ], 404);
        }

        try {
            DB::transaction(function () use ($product) {

                $quantity = $product->stock->quantity;

                // 1️⃣ Create stock log (removed)
                StockLog::create([
                    'product_id' => $product->id,
                    'quantity_change' => $quantity, // always positive
                    'action' => 'removed',
                ]);

                // 2️⃣ Delete stock
                $product->stock->delete();
            });

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error Occurred While Deleting Stock',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Stock Deleted Successfully',
        ]);
    }
}
