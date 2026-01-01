<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\ProductStoreRequest;
use App\Http\Assemblers\MenuAssembler;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Exception;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $service
    ) {}

    /**
     * Create a new menu product with options.
     * Endpoint: POST /api/menu/products
     */
    public function store(ProductStoreRequest $request): JsonResponse
    {
        try {
            $user = $request->user();

            // 1. Assemble Request -> DTO
            $dto = MenuAssembler::toProductCreateDTO($request);

            // 2. Service Logic
            $result = $this->service->createProduct($user, $dto);

            // 3. Response
            return self::success($result->toArray(), 'Product added successfully', 201);

        } catch (Exception $e) {
            // Check for known "user friendly" exceptions vs system errors
            $code = $e->getMessage() === "Category not found or invalid." ? 400 : 500;
            return self::error($e->getMessage(), $code);
        }
    }
}
