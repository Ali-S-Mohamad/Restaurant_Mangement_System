<?php

declare(strict_types=1);

namespace App\DTOs\Menu;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\UploadedFile;

/**
 * Class ProductCreateDTO
 * Data required to create a new menu item with its options.
 */
final readonly class ProductCreateDTO implements Arrayable
{
    /**
     * @param ProductOptionDTO[] $options List of add-ons/variants
     */
    public function __construct(
        public int $categoryId,
        public string $name,
        public ?string $description,
        public float $price,
        public ?UploadedFile $image = null,
        public bool $isAvailable = true,
        public array $options = []
    ) {}

    public static function fromValidatedData(array $data): self
    {
        // Transform options array to DTO objects
        $options = array_map(
            fn($opt) => ProductOptionDTO::fromArray($opt),
            $data['options'] ?? []
        );

        return new self(
            categoryId: (int) $data['category_id'],
            name: $data['name'],
            description: $data['description'] ?? null,
            price: (float) $data['price'],
            image: $data['image'] ?? null,
            isAvailable: filter_var($data['is_available'] ?? true, FILTER_VALIDATE_BOOLEAN),
            options: $options
        );
    }

    public function toArray(): array
    {
        return [
            ...get_object_vars($this),
            'options' => array_map(fn($o) => $o->toArray(), $this->options)
        ];
    }
}
