<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the products with supplier and stock info.
     */
    public function index()
    {
        try {
            $products = Product::with(['supplier', 'stock'])->get();
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error Occurred',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Products Retrieved Successfully',
            'products' => $products,
        ], 200);
    }

    /**
     * Show a single product with stock and supplier.
     */
    public function show($id)
    {
        $product = Product::with(['stock', 'supplier'])->find($id);

        if (! $product) {
            return response()->json(['message' => 'Product Not Found'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product Retrieved Successfully',
            'product' => $product,
        ], 200);
    }

    /**
     * Store a newly created product and its stock.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'quantity' => 'required|integer|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        try {
            DB::transaction(function () use ($request, &$product) {

                $product = Product::create([
                    'name' => $request->name,
                    'description' => $request->description,
                    'price' => $request->price,
                    'supplier_id' => $request->supplier_id,
                ]);

                $stock = Stock::create([
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                    'total_products_price' => $request->price * $request->quantity,
                ]);

                StockLog::create([
                    'product_id' => $product->id,
                    'quantity_change' => $request->quantity,
                    'action' => 'added',
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error Occurred While Creating Product',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product Created Successfully',
            'product' => $product->load('stock', 'supplier'),
        ], 201);
    }

    /**
     * Update the specified product and its stock.
     */
    public function update(Request $request, $id)
    {
        $product = Product::with('stock')->find($id);

        if (! $product) {
            return response()->json(['message' => 'Product Not Found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|integer|min:0',
            'quantity' => 'sometimes|required|integer|min:0',
            'supplier_id' => 'sometimes|required|exists:suppliers,id',
        ]);

        try {
            DB::transaction(function () use ($product, $validated) {

                $product->update($validated);

                if (isset($validated['quantity'])) {
                    $oldQuantity = $product->stock ? $product->stock->quantity : 0;
                    $newQuantity = $validated['quantity'];

                    // Update Stock
                    if ($product->stock) {
                        $product->stock->update(['quantity' => $newQuantity]);
                    } else {
                        Stock::create([
                            'product_id' => $product->id,
                            'quantity' => $newQuantity,
                            'total_products_price' => $product->price * $newQuantity,
                        ]);
                    }

                    // Create Stock Log
                    $quantityChange = $newQuantity - $oldQuantity;
                    if ($quantityChange != 0) {
                        StockLog::create([
                            'product_id' => $product->id,
                            'quantity_change' => abs($quantityChange),
                            'action' => $quantityChange > 0 ? 'added' : 'removed',
                        ]);
                    }
                }
            });
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error Occurred While Updating Product',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product Updated Successfully',
            'product' => $product->load('stock', 'supplier'),
        ]);
    }

    /**
     * Remove the specified product.
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (! $product) {
            return response()->json(['message' => 'Product Not Found'], 404);
        }

        try {
            $product->delete();
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error Occurred While Deleting Product',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product Deleted Successfully',
        ]);
    }
}
