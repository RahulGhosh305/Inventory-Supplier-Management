<?php

namespace App\Http\Controllers;

use App\Models\StockLog;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Stock Logs')]
class StockLogController extends Controller
{
    /**
     ** STOCK LOGS
     **/
    #[OA\Get(
        path: '/stock-logs',
        tags: ['Stock Logs'],
        summary: 'Get All Stock Logs',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Stock Logs Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Stock Logs Retrieved Successfully'),
                        new OA\Property(
                            property: 'stock_logs',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer'),
                                    new OA\Property(property: 'product_id', type: 'integer'),
                                    new OA\Property(property: 'quantity_change', type: 'integer'),
                                    new OA\Property(property: 'type', type: 'string'),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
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
        $stockLogs = StockLog::all();

        return response()->json([
            'success' => true,
            'message' => 'Stock Logs Retrieved Successfully',
            'stock_logs' => $stockLogs,
        ], 200);
    }

    /**
     ** STORE
     **/
    public function store(Request $request) {}

    /**
     ** SHOW
     **/
    public function show(string $id)
    {
        //
    }

    /**
     ** UPDATE
     **/
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     ** DELETE
     **/
    #[OA\Delete(
        path: '/stock-log/{id}',
        tags: ['Stock Logs'],
        summary: 'Delete Stock Log',
        description: 'Delete a stock log by its ID',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Stock Log ID',
                schema: new OA\Schema(type: 'integer', example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Stock Log Deleted Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Stock Log Deleted Successfully'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Stock Log Not Found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Stock Log Not Found'),
                    ]
                )
            ),
        ]
    )]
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
