<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\Menu\CategoryCreateDTO;
use App\DTOs\Menu\CategoryResponseDTO;
use App\Models\Restaurant;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Class MenuService
 *
 * Provides business logic for managing the restaurant's menu hierarchy,
 * specifically categories and their underlying products. It ensures data
 * integrity and storage efficiency through structured DTOs and atomic operations.
 */
class MenuService
{
    /**
     * The storage disk used for menu-related assets.
     */
    private const DISK = 'public';

    /**
     * Create a new category for a specific restaurant.
     *
     * Workflow Strategy:
     * 1. Pre-Transaction I/O: Handle the image upload first. This avoids keeping
     * the database connection busy/locked during slow disk or cloud storage writes.
     * 2. Atomic Database Operation: Perform the DB record creation.
     * 3. Fault Tolerance: If the DB fails, the uploaded image is deleted to prevent
     * orphaned files (Storage Hygiene).
     *
     * @param Restaurant $restaurant The restaurant instance owning this category.
     * @param CategoryCreateDTO $dto Data Transfer Object containing validated input.
     * @return CategoryResponseDTO Structured response containing the new category data.
     * @throws Throwable Triggers a rollback and cleanup if storage or DB operations fail.
     */
    public function createCategory(Restaurant $restaurant, CategoryCreateDTO $dto): CategoryResponseDTO
    {
        // 1. Handle File Upload BEFORE the transaction.
        // This optimization prevents DB lock contention during high traffic.
        $imagePath = $this->uploadImage($restaurant->id, $dto);

        try {
            return DB::transaction(function () use ($restaurant, $dto, $imagePath) {
                // 2. Persist the category record linked to the restaurant.
                $category = $restaurant->categories()->create([
                    'name'       => $dto->name,
                    'image_path' => $imagePath,
                    'is_visible' => $dto->isVisible,
                    'sort_order' => $dto->sortOrder
                ]);

                // Return a clean DTO rather than the Model to maintain architectural boundaries.
                return CategoryResponseDTO::fromModel($category);
            });
        } catch (Throwable $e) {
            // 3. Immediate Cleanup: Remove the orphaned image file if the database insert fails.
            if ($imagePath) {
                Storage::disk(self::DISK)->delete($imagePath);
            }
            throw $e;
        }
    }

    /**
     * Retrieve a list of all categories associated with a restaurant.
     *
     * Performance Optimizations:
     * - Uses withCount('products') to avoid N+1 query issues when displaying product totals.
     * - Maps the collection to an array of DTOs for consistent API/Front-end responses.
     *
     * @param Restaurant $restaurant The restaurant instance.
     * @return array<CategoryResponseDTO> A collection-mapped array of Response DTOs.
     */
    public function getCategories(Restaurant $restaurant): array
    {
        return $restaurant->categories()
            ->withCount('products') // Efficiently load the number of products per category.
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(fn(Category $category) => CategoryResponseDTO::fromModel($category))
            ->all();
    }

    /**
     * Internal helper to handle category image persistence.
     *
     * @param int $restaurantId Used to organize files in a tenant-specific folder structure.
     * @param CategoryCreateDTO $dto
     * @return string|null The relative path of the stored file, or null if no image was provided.
     */
    private function uploadImage(int $restaurantId, CategoryCreateDTO $dto): ?string
    {
        if (!$dto->image) {
            return null;
        }

        // Standardized pathing for easier multi-tenant file management.
        return $dto->image->store("restaurants/{$restaurantId}/categories", self::DISK);
    }
}
