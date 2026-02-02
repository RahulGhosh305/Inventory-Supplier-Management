<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Stocks')]
class StockController extends Controller
{
    /**
     ** STOCKS LISTING
     **/
    #[OA\Get(
        path: '/stocks',
        tags: ['Stocks'],
        summary: 'Get All Stocks',
        description: 'Retrieve all stocks with their associated product details',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Stocks Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Stocks Retrieved Successfully'),
                        new OA\Property(
                            property: 'stocks',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'product_id', type: 'integer', example: 1),
                                    new OA\Property(property: 'quantity', type: 'integer', example: 50),
                                    new OA\Property(
                                        property: 'product',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example : 1),
                                            new OA\Property(property: 'name', type: 'string', example : 'Product A'),
                                            new OA\Property(property: 'price', type: 'number', format: 'float', example : 250.50),
                                        ]
                                    ),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(
                response : 500,
                description : 'Server Error',
                content : new OA\JsonContent(
                    properties : [
                        new OA\Property(property: 'message', type: 'string', example: 'Error Occurred'),
                        new OA\Property(property: 'error', type: 'string', example: 'Database connection failed'),
                    ]
                )
            ),
        ]
    )]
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
     ** SHOW
     **/
    #[OA\Get(
        path: '/stock/{product_id}',
        tags: ['Stocks'],
        summary: 'Get Stock for a Product',
        description: 'Retrieve stock details for a specific product',
        parameters: [
            new OA\Parameter(
                name: 'product_id',
                in: 'path',
                required: true,
                description: 'Product ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Stock Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Stock Retrieved Successfully'),
                        new OA\Property(
                            property: 'stock',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example : 1),
                                new OA\Property(property: 'product_id', type: 'integer', example : 1),
                                new OA\Property(property: 'quantity', type: 'integer', example : 50),
                                new OA\Property(
                                    property: 'product',
                                    type: 'object',
                                    properties : [
                                        new OA\Property(property: 'id', type: 'integer', example : 1),
                                        new OA\Property(property: 'name', type: 'string', example : 'Product A'),
                                        new OA\Property(property: 'price', type: 'number', format: 'float', example : 250.50),
                                    ]
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response : 404,
                description : 'Stock Not Found',
                content : new OA\JsonContent(
                    properties : [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Stock Not Found'),
                    ]
                )
            ),
        ]
    )]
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
     ** UPDARE
     **/
    #[OA\Put(
        path: '/stock/{product_id}',
        tags: ['Stocks'],
        summary: 'Update Stock Quantity',
        description: 'Update the quantity of stock for a specific product',
        parameters: [
            new OA\Parameter(
                name: 'product_id',
                in: 'path',
                required: true,
                description: 'Product ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'quantity', type: 'integer', example : 100),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response : 200,
                description : 'Stock Updated Successfully',
                content : new OA\JsonContent(
                    properties : [
                        new OA\Property(property: 'success', type: 'boolean', example : true),
                        new OA\Property(property: 'message', type: 'string', example : 'Stock Updated Successfully'),
                        new OA\Property(
                            property : 'stock',
                            type : 'object',
                            properties : [
                                new OA\Property(property : 'id', type : 'integer', example : 1),
                                new OA\Property(property : 'product_id', type : 'integer', example : 1),
                                new OA\Property(property : 'quantity', type : 'integer', example : 100),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response : 422,
                description : 'Validation Error',
                content : new OA\JsonContent(
                    properties : [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Stock quantity must be greater than zero'),
                    ]
                )
            ),
            new OA\Response(
                response : 500,
                description : 'Server Error',
                content : new OA\JsonContent(
                    properties : [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Error Occurred While Updating Stock'),
                    ]
                )
            ),
        ]
    )]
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
     ** DELETE
     **/
    #[OA\Delete(
        path: '/stock/{productId}',
        tags: ['Stocks'],
        summary: 'Delete Stock',
        description: 'Delete the stock for a specific product',
        parameters: [
            new OA\Parameter(
                name: 'productId',
                in: 'path',
                required: true,
                description: 'Product ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Stock Deleted Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Stock Deleted Successfully'),
                    ]
                )
            ),
            new OA\Response(
                response : 404,
                description : 'Stock Not Found',
                content : new OA\JsonContent(
                    properties : [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Stock Not Found'),
                    ]
                )
            ),
        ]
    )]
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
