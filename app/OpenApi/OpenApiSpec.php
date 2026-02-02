<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Inventory Supplier Management System API',
    description: 'Documentation for Inventory Supplier Management System API',
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000/api',
    description: 'Local Development Server'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    in: 'header',
)]
class OpenApiSpec
{
    // This class is only for Swagger metadata
}
