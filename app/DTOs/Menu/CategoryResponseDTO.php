<?php

declare(strict_types=1);

namespace App\DTOs\Menu;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Facades\Storage;

/**
 * Class CategoryResponseDTO
 * Defines the public structure of a category resource for API response.
 */
final readonly class CategoryResponseDTO implements Arrayable
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $imageUrl,
        public bool $isVisible,
        public int $productsCount
    ) {}

    public static function fromModel($model): self
    {
        return new self(
            id: $model->id,
            name: $model->name,
            imageUrl: $model->image_path ? Storage::url($model->image_path) : null,
            isVisible: (bool) $model->is_visible,
            productsCount: (int) $model->products_count // Requires withCount('products') in query
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
