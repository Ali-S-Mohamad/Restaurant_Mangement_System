<?php

declare(strict_types=1);

namespace App\DTOs\Menu;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\UploadedFile;

/**
 * Class CategoryCreateDTO
 * Defines the contract for creating a new menu category.
 */
final readonly class CategoryCreateDTO implements Arrayable
{
    public function __construct(
        public string $name,
        public ?UploadedFile $image = null,
        public bool $isVisible = true,
        public int $sortOrder = 0
    ) {}

    public static function fromValidatedData(array $data): self
    {
        return new self(
            name: $data['name'],
            image: $data['image'] ?? null,
            isVisible: filter_var($data['is_visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
            sortOrder: (int) ($data['sort_order'] ?? 0)
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
