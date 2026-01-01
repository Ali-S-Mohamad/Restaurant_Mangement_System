<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\Menu\ProductCreateDTO;
use App\DTOs\Menu\ProductResponseDTO;
use App\Models\Product;
use App\Models\User;
use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;
use Throwable;

/**
 * Class ProductService
 *
 * Manages the product lifecycle within the menu system.
 * This service is architected to prioritize database performance by isolating
 * expensive I/O operations from transaction locks and ensuring strict ownership
 * validation to prevent unauthorized data access.
 */
class ProductService
{
    /**
     * The storage disk designated for public-facing assets.
     */
    private const DISK = 'public';

    /**
     * Orchestrates the creation of a new product and its associated options.
     * * The workflow follows a "Validate-Upload-Transact" pattern:
     * 1. Validate domain requirements and ownership.
     * 2. Handle file system I/O before locking DB rows.
     * 3. Execute database writes within an atomic transaction.
     *
     * @param User $user The authenticated user performing the action.
     * @param ProductCreateDTO $dto Data Transfer Object containing product details.
     * @return ProductResponseDTO The structured response representing the new product.
     * @throws Throwable If any part of the process fails, triggering a DB rollback and I/O cleanup.
     */
    public function createProduct(User $user, ProductCreateDTO $dto): ProductResponseDTO
    {
        // 1. Domain Validation: Ensure the user owns a restaurant and the category belongs to it.
        $restaurant = $this->getAndValidateRestaurant($user);
        $this->validateCategoryOwnership($restaurant, $dto->categoryId);

        // 2. I/O Optimization: Uploading the image before the transaction starts
        // ensures that the DB connection isn't held open while waiting for disk/cloud storage.
        $imagePath = $this->uploadProductImage($restaurant->id, $dto);

        try {
            return DB::transaction(function () use ($restaurant, $dto, $imagePath) {
                // 3. Persistence: Create the parent product record.
                $product = $this->persistProduct($restaurant, $dto, $imagePath);

                // 4. Batch Processing: Bulk insert options to minimize database round-trips.
                if (!empty($dto->options)) {
                    $this->attachOptions($product, $dto->options);
                }

                // Eager loading 'options' here ensures the Response DTO has all data
                // without triggering additional N+1 queries outside the service.
                return ProductResponseDTO::fromModel($product->load('options'));
            });
        } catch (Throwable $e) {
            // 5. Fault Tolerance: If the database write fails, we must purge
            // the newly uploaded image to prevent orphaned files in storage.
            $this->cleanupImage($imagePath);
            throw $e;
        }
    }

    /**
     * Retrieves the restaurant associated with the user.
     *
     * @param User $user
     * @return Restaurant
     * @throws Exception If no restaurant is linked to the user.
     */
    private function getAndValidateRestaurant(User $user): Restaurant
    {
        $restaurant = $user->restaurant;

        if (!$restaurant) {
            throw new Exception("User does not have a restaurant associated.");
        }

        return $restaurant;
    }

    /**
     * Security Check: Validates that the provided category ID actually
     * belongs to the authenticated user's restaurant (IDOR prevention).
     *
     * @param Restaurant $restaurant
     * @param int $categoryId
     * @return void
     * @throws Exception If the category is invalid or belongs to another tenant.
     */
    private function validateCategoryOwnership(Restaurant $restaurant, int $categoryId): void
    {
        // We use exists() instead of find() to reduce memory usage and query overhead.
        $exists = $restaurant->categories()->where('id', $categoryId)->exists();

        if (!$exists) {
            throw new Exception("Invalid category provided for this restaurant.");
        }
    }

    /**
     * Stores the product image and returns the relative storage path.
     *
     * @param int $restaurantId
     * @param ProductCreateDTO $dto
     * @return string|null
     */
    private function uploadProductImage(int $restaurantId, ProductCreateDTO $dto): ?string
    {
        if (!$dto->image) {
            return null;
        }

        return $dto->image->store("restaurants/{$restaurantId}/products", self::DISK);
    }

    /**
     * Encapsulates the product creation logic using Eloquent relationships.
     *
     * @param Restaurant $restaurant
     * @param ProductCreateDTO $dto
     * @param string|null $imagePath
     * @return Product
     */
    private function persistProduct(Restaurant $restaurant, ProductCreateDTO $dto, ?string $imagePath): Product
    {
        return $restaurant->products()->create([
            'category_id'  => $dto->categoryId,
            'name'         => $dto->name,
            'description'  => $dto->description,
            'price'        => $dto->price,
            'image_path'   => $imagePath,
            'is_available' => $dto->isAvailable,
        ]);
    }

    /**
     * Handles bulk insertion of product options to optimize DB performance.
     *
     * @param Product $product
     * @param array $options Array of option objects from the DTO.
     * @return void
     */
    private function attachOptions(Product $product, array $options): void
    {
        $optionsData = array_map(fn($opt) => [
            'name'             => $opt->name,
            'price_adjustment' => $opt->priceAdjustment
        ], $options);

        $product->options()->createMany($optionsData);
    }

    /**
     * Removes a file from storage in the event of a transaction rollback.
     *
     * @param string|null $path
     * @return void
     */
    private function cleanupImage(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
