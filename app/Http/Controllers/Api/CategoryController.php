<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Menu\CategoryStoreRequest; // Custom Form Request
use App\Http\Assemblers\MenuAssembler;
use App\Services\MenuService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class CategoryController extends Controller
{
    public function __construct(
        protected MenuService $service
    ) {}

    /**
     * List all categories.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        // Assuming "restaurant" relationship exists on User model
        $restaurant = $request->user()->restaurant;

        if (!$restaurant) {
            return self::error('User is not linked to any restaurant', 403);
        }

        $data = $this->service->getCategories($restaurant);

        return self::success($data, 'Categories retrieved successfully');
    }

    /**
     * Create a new category.
     *
     * @param CategoryStoreRequest $request
     * @return JsonResponse
     */
    public function store(CategoryStoreRequest $request): JsonResponse
    {
        try {
            $restaurant = $request->user()->restaurant;

            // 1. Transform Request -> DTO
            $createDto = MenuAssembler::toCategoryCreateDTO($request);

            // 2. Execute Business Logic
            $responseDto = $this->service->createCategory($restaurant, $createDto);

            // 3. Return Success Response
            return self::success($responseDto->toArray(), 'Category created successfully', 201);

        } catch (Exception $e) {
            // In Production, log the error and return a generic message
            return self::error('Failed to create category: ' . $e->getMessage(), 500);
        }
    }
}
