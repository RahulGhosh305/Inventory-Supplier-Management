<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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
     * Store a newly created resource in storage.
     */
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
     * Display the specified resource.
     */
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
     * Update the specified resource in storage.
     */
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
     * Remove the specified resource from storage.
     */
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
