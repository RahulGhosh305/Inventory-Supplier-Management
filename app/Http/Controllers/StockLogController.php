<?php

namespace App\Http\Controllers;

use App\Models\StockLog;
use Illuminate\Http\Request;

class StockLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stockLogs = StockLog::all();

        return response()->json([
            'success' => true,
            'message' => 'Stock Logs Retrieved Successfully',
            'stock_logs' => $stockLogs,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stockLog = StockLog::find($id);

        if (! $stockLog) {
            return response()->json(['message' => 'Stock Log Not Found'], 404);
        }

        $stockLog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Stock Log Deleted Successfully',
        ]);
    }
}
