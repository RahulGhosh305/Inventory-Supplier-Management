<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Orders')]
class OrderController extends Controller
{
    /**
     ** Index
     **/
    #[OA\Get(
        path: '/orders',
        tags: ['Orders'],
        summary: 'Get All Orders',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Orders Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Orders Retrieved Successfully'),
                        new OA\Property(
                            property: 'orders',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer'),
                                    new OA\Property(property: 'product_id', type: 'integer'),
                                    new OA\Property(property: 'quantity', type: 'integer'),
                                    new OA\Property(property: 'total_price', type: 'number', format: 'float'),
                                    new OA\Property(property: 'status', type: 'string'),
                                ]
                            )
                        ),
                    ]
                )
            ),
        ]
    )]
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
     ** STORE
     */
    #[OA\Post(
        path: '/order',
        tags: ['Orders'],
        summary: 'Create New Order',
        description: 'Create a new order with product, quantity, total price and status',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['product_id', 'quantity', 'total_price', 'status'],
                properties: [
                    new OA\Property(
                        property: 'product_id',
                        type: 'integer',
                        example: 1,
                        description: 'ID of the product'
                    ),
                    new OA\Property(
                        property: 'quantity',
                        type: 'integer',
                        example: 2,
                        description: 'Quantity of the product'
                    ),
                    new OA\Property(
                        property: 'total_price',
                        type: 'number',
                        format: 'float',
                        example: 500.00,
                        description: 'Total price of the order'
                    ),
                    new OA\Property(
                        property: 'status',
                        type: 'string',
                        example: 'pending',
                        description: 'Order status'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Order Created Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Order Created Successfully'),
                        new OA\Property(
                            property: 'order',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'product_id', type: 'integer', example: 1),
                                new OA\Property(property: 'quantity', type: 'integer', example: 2),
                                new OA\Property(property: 'total_price', type: 'number', format: 'float', example: 500.00),
                                new OA\Property(property: 'status', type: 'string', example: 'pending'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation Error'
            ),
        ]
    )]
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
     ** SHOW
     **/
    #[OA\Get(
        path: '/orders/{id}',
        tags: ['Orders'],
        summary: 'Get Single Order',
        description: 'Retrieve a single order by its ID',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Order ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single Order Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Single Order Retrieved Successfully'),
                        new OA\Property(
                            property: 'order',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'product_id', type: 'integer', example: 1),
                                new OA\Property(property: 'quantity', type: 'integer', example: 2),
                                new OA\Property(property: 'total_price', type: 'number', format: 'float', example: 500.00),
                                new OA\Property(property: 'status', type: 'string', example: 'pending'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Order Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Order Not Found'),
                    ]
                )
            ),
        ]
    )]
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
     ** UPDATE
     **/
    #[OA\Put(
        path: '/orders/{id}',
        tags: ['Orders'],
        summary: 'Update Order',
        description: 'Update an existing order by ID',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Order ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'product_id',
                        type: 'integer',
                        example: 2,
                        description: 'Updated product ID'
                    ),
                    new OA\Property(
                        property: 'quantity',
                        type: 'integer',
                        example: 5,
                        description: 'Updated quantity'
                    ),
                    new OA\Property(
                        property: 'total_price',
                        type: 'number',
                        format: 'float',
                        example: 1000.00,
                        description: 'Updated total price'
                    ),
                    new OA\Property(
                        property: 'status',
                        type: 'string',
                        example: 'completed',
                        description: 'Updated order status'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Order Updated Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Order Updated Successfully'),
                        new OA\Property(
                            property: 'order',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'product_id', type: 'integer', example: 2),
                                new OA\Property(property: 'quantity', type: 'integer', example: 5),
                                new OA\Property(property: 'total_price', type: 'number', format: 'float', example: 1000.00),
                                new OA\Property(property: 'status', type: 'string', example: 'completed'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Order Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Order Not Found'),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation Error'
            ),
        ]
    )]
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
     ** REMOVE
     **/
    #[OA\Delete(
        path: '/orders/{id}',
        tags: ['Orders'],
        summary: 'Delete Order',
        description: 'Delete an existing order by ID',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Order ID to delete',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Order Deleted Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Order Deleted Successfully'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Order Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Order Not Found'),
                    ]
                )
            ),
        ]
    )]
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
