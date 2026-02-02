<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Suppliers')]
class SupplierController extends Controller
{
    /**
     ** SUPPLIER LISTING
     **/
    #[OA\Get(
        path: '/suppliers',
        tags: ['Suppliers'],
        summary: 'Get All Suppliers',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Suppliers Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Suppliers Retrieved Successfully'),
                        new OA\Property(
                            property: 'suppliers',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer'),
                                    new OA\Property(property: 'name', type: 'string'),
                                    new OA\Property(property: 'email', type: 'string'),
                                    new OA\Property(property: 'phone', type: 'string'),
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
        try {
            $suppliers = Supplier::with('products')->get();

            return response()->json([
                'success' => true,
                'message' => 'Suppliers Retrieved Successfully',
                'suppliers' => $suppliers,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error Occurred',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Suppliers Retrieved Successfully',
            'suppliers' => $suppliers,
        ], 200);

    }

    /**
     ** STORE
     **/
    #[OA\Post(
        path: '/supplier',
        tags: ['Suppliers'],
        summary: 'Create New Supplier',
        description: 'Create a new supplier with name, email, and phone',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Supplier X'),
                    new OA\Property(property: 'email', type: 'string', example: 'supplier@example.com'),
                    new OA\Property(property: 'phone', type: 'string', example: '+8801712345678'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Supplier Created Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Supplier Created Successfully'),
                        new OA\Property(
                            property: 'supplier',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'Supplier X'),
                                new OA\Property(property: 'email', type: 'string', example: 'supplier@example.com'),
                                new OA\Property(property: 'phone', type: 'string', example: '+8801712345678'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation Error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'The name field is required.'),
                        new OA\Property(property: 'errors', type: 'object', example: ['name' => ['The name field is required.']]),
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
    public function store(Request $request)
    {
        $supplier = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            $supplier = Supplier::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Supplier Created Successfully',
                'supplier' => $supplier,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error Occurred',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     ** SHOW
     **/
    #[OA\Get(
        path: '/suppliers/{id}',
        tags: ['Suppliers'],
        summary: 'Get Single Supplier',
        description: 'Retrieve a single supplier by its ID, including all related products',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Supplier ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Single Supplier Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Single Supplier Retrieved Successfully'),
                        new OA\Property(
                            property: 'supplier',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'Supplier X'),
                                new OA\Property(property: 'email', type: 'string', example: 'supplier@example.com'),
                                new OA\Property(property: 'phone', type: 'string', example: '+8801712345678'),
                                new OA\Property(
                                    property: 'products',
                                    type: 'array',
                                    items: new OA\Items(
                                        type: 'object',
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 1),
                                            new OA\Property(property: 'name', type: 'string', example: 'Product A'),
                                            new OA\Property(property: 'description', type: 'string', example: 'Description of Product A'),
                                            new OA\Property(property: 'price', type: 'number', format: 'float', example: 250.50),
                                            new OA\Property(property: 'quantity', type: 'integer', example: 50),
                                        ]
                                    )
                                ),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Supplier Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Supplier Not Found'),
                    ]
                )
            ),
        ]
    )]
    public function show(string $id)
    {
        $supplier = Supplier::with('products')->find($id);
        if (! $supplier) {
            return response()->json(['message' => 'Supplier Not Found'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Single Supplier Retrieved Successfully',
            'supplier' => $supplier,
        ], 200);
    }

    /**
     ** UPDATE
     **/
    #[OA\Put(
        path: '/api/suppliers/{id}',
        tags: ['Suppliers'],
        summary: 'Update Supplier',
        description: 'Update an existing supplier by ID',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Supplier ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Supplier Updated'),
                    new OA\Property(property: 'email', type: 'string', example: 'updated@example.com'),
                    new OA\Property(property: 'phone', type: 'string', example: '+8801712345678'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Supplier Updated Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Supplier Updated Successfully'),
                        new OA\Property(
                            property: 'supplier',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'Supplier Updated'),
                                new OA\Property(property: 'email', type: 'string', example: 'updated@example.com'),
                                new OA\Property(property: 'phone', type: 'string', example: '+8801712345678'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Supplier Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Supplier Not Found'),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validation Error',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'The name field is required.'),
                        new OA\Property(property: 'errors', type: 'object', example: ['name' => ['The name field is required.']]),
                    ]
                )
            ),
        ]
    )]
    public function update(Request $request, string $id)
    {
        $supplier = Supplier::find($id);

        if (! $supplier) {
            return response()->json(['message' => 'Supplier Not Found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|nullable|string|email|max:255',
            'phone' => 'sometimes|nullable|string|max:20',
        ]);

        $supplier->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Supplier Updated Successfully',
            'supplier' => $supplier,
        ]);
    }

    /**
     ** REMOVE
     **/
    #[OA\Delete(
        path: '/supplier/{id}',
        tags: ['Suppliers'],
        summary: 'Delete a Supplier',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Supplier ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Supplier Deleted Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Supplier Deleted Successfully'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Supplier Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Supplier Not Found'),
                    ]
                )
            ),
        ]
    )]
    public function destroy(string $id)
    {
        $supplier = Supplier::find($id);

        if (! $supplier) {
            return response()->json(['message' => 'Supplier Not Found'], 404);
        }

        $supplier->delete();

        return response()->json([
            'success' => true,
            'message' => 'Supplier Deleted Successfully',
        ]);
    }
}
