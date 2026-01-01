<?php

declare (strict_types = 1);

namespace App\Http\Assemblers;

use Illuminate\Http\Request;
use App\DTOs\Menu\ProductCreateDTO;
use App\DTOs\Menu\CategoryCreateDTO;
use App\DTOs\Menu\CategoryResponseDTO;
use App\Http\Requests\Menu\ProductStoreRequest;
use App\Http\Requests\Menu\CategoryStoreRequest;

/**
 * Class MenuAssembler
 * Transforms requests to DTOs and Models to Response DTOs.
 */
final class MenuAssembler
{
    /**
     * Convert Request to DTO.
     */
    public static function toCategoryCreateDTO(CategoryStoreRequest $request): CategoryCreateDTO
    {
        // Assuming validation is done via FormRequest or inside Controller before calling this
        return CategoryCreateDTO::fromValidatedData($request->validated());
    }

    /**
     * Convert Model to Response DTO.
     */
    public static function toCategoryResponse(mixed $category): CategoryResponseDTO
    {
        return CategoryResponseDTO::fromModel($category);
    }

    public static function toProductCreateDTO(ProductStoreRequest $request): ProductCreateDTO
    {
        return ProductCreateDTO::fromValidatedData($request->validated());
    }
}
