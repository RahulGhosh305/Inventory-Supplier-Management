<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;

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

            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'supplier_id' => $request->supplier_id,
            ]);

            Stock::create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);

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
            $product->update($validated);

            if (isset($validated['quantity'])) {
                if ($product->stock) {
                    $product->stock->update(['quantity' => $validated['quantity']]);
                } else {
                    Stock::create([
                        'product_id' => $product->id,
                        'quantity' => $validated['quantity'],
                    ]);
                }
            }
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
