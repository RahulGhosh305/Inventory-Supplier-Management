<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Users')]
class UserController extends Controller
{
    /**
     ** USERS
     **/
    #[OA\Get(
        path: '/users',
        tags: ['Users'],
        summary: 'Get All Users',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Users Retrieved Successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Users Retrieved Successfully'),
                        new OA\Property(
                            property: 'users',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer'),
                                    new OA\Property(property: 'name', type: 'string'),
                                    new OA\Property(property: 'email', type: 'string'),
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
        $users = User::all();

        return response()->json([
            'success' => true,
            'message' => 'Users retrieved successfully',
            'users' => $users,
        ]);
    }

    /**
     ** STORE
     **/
    public function store(Request $request)
    {
        //
    }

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
    public function destroy(string $id)
    {
        //
    }
}
