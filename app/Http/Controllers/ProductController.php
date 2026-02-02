<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Products')]
class ProductController extends Controller
{
    /**
     ** PRODUCTS LIST
     **/
    #[OA\Get(
        path: '/products',
        tags: ['Products'],
        summary: 'Get All Products',
        description: 'Retrieve all products with their supplier and stock details',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Products Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Products Retrieved Successfully'),
                        new OA\Property(
                            property: 'products',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'name', type: 'string', example: 'Product A'),
                                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 250.50),
                                    new OA\Property(
                                        property: 'supplier',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 1),
                                            new OA\Property(property: 'name', type: 'string', example: 'Supplier X'),
                                            new OA\Property(property: 'email', type: 'string', example: 'supplier@example.com'),
                                        ]
                                    ),
                                    new OA\Property(
                                        property: 'stock',
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 1),
                                            new OA\Property(property: 'quantity', type: 'integer', example: 50),
                                            new OA\Property(property: 'warehouse_location', type: 'string', example: 'Warehouse A'),
                                        ]
                                    ),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: 'Server Error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Error Occurred'),
                        new OA\Property(property: 'error', type: 'string', example: 'Database connection failed'),
                    ]
                )
            ),
        ]
    )]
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
     ** SHOW
     **/
    #[OA\Get(
        path: '/api/products/{id}',
        tags: ['Products'],
        summary: 'Get Single Product',
        description: 'Retrieve a single product by its ID, including supplier and stock details',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Product ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Product Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Product Retrieved Successfully'),
                        new OA\Property(
                            property: 'product',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'Product A'),
                                new OA\Property(property: 'price', type: 'number', format: 'float', example: 250.50),
                                new OA\Property(
                                    property: 'supplier',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 1),
                                        new OA\Property(property: 'name', type: 'string', example: 'Supplier X'),
                                        new OA\Property(property: 'email', type: 'string', example: 'supplier@example.com'),
                                    ]
                                ),
                                new OA\Property(
                                    property: 'stock',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'integer', example: 1),
                                        new OA\Property(property: 'quantity', type: 'integer', example: 50),
                                        new OA\Property(property: 'warehouse_location', type: 'string', example: 'Warehouse A'),
                                    ]
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Product Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Product Not Found'),
                    ]
                )
            ),
        ]
    )]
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
     ** STORE
     **/
    #[OA\Post(
        path: '/product',
        tags: ['Products'],
        summary: 'Create New Product',
        description: 'Create a new product with name, description, price, quantity and supplier_id',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'price', 'quantity', 'supplier_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Product A'),
                    new OA\Property(property: 'description', type: 'string', example: 'Description of Product A'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example: 250.50),
                    new OA\Property(property: 'quantity', type: 'integer', example: 50),
                    new OA\Property(property: 'supplier_id', type: 'integer', example: 1),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Product Created Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Product Created Successfully'),
                        new OA\Property(
                            property: 'product',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer'),
                                new OA\Property(property: 'name', type: 'string'),
                                new OA\Property(property: 'description', type: 'string'),
                                new OA\Property(property: 'price', type: 'number'),
                                new OA\Property(property: 'supplier_id', type: 'integer'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response : 422,
                description : 'Validation Error'
            ),
        ]
    )]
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
     ** UPDATE
     **/
    #[OA\Put(
        path: '/products/{id}',
        tags: ['Products'],
        summary: 'Update Product',
        description: 'Update an existing product with new details',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Product ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'price', 'quantity', 'supplier_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Updated Product Name'),
                    new OA\Property(property: 'description', type: 'string', example: 'Updated Product Description'),
                    new OA\Property(property: 'price', type: 'number', format: 'float', example : 250.50),
                    new OA\Property(property: 'quantity', type: 'integer', example : 50),
                    new OA\Property(property: 'supplier_id', type: 'integer', example : 1),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response : 200,
                description : 'Product Updated Successfully',
                content : new OA\JsonContent(
                    properties : [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Product Updated Successfully'),
                        new OA\Property(
                            property: 'product',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer'),
                                new OA\Property(property: 'name', type: 'string'),
                                new OA\Property(property: 'description', type: 'string'),
                                new OA\Property(property: 'price', type: 'number'),
                                new OA\Property(property: 'supplier_id', type: 'integer'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response : 422,
                description : 'Validation Error'
            ),
        ]
    )]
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
     ** REMOVE
     **/
    #[OA\Delete(
        path: '/products/{id}',
        tags: ['Products'],
        summary: 'Delete Product',
        description: 'Delete a product by its ID',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Product ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Product Deleted Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Product Deleted Successfully'),
                    ]
                )
            ),
            new OA\Response(
                response : 404,
                description : 'Product Not Found'
            ),
        ]
    )]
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
