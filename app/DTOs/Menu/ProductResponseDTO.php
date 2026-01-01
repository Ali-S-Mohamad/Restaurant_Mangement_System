<?php

declare(strict_types=1);

namespace App\DTOs\Menu;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Facades\Storage;

final readonly class ProductResponseDTO implements Arrayable
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $description,
        public float $price,
        public string $formattedPrice,
        public ?string $imageUrl,
        public bool $isAvailable,
        public array $options // Array of plain objects/arrays
    ) {}

    public static function fromModel($model): self
    {
        return new self(
            id: $model->id,
            name: $model->name,
            description: $model->description,
            price: (float) $model->price,
            formattedPrice: number_format((float)$model->price, 0) . ' IQD',
            imageUrl: $model->image_path ? Storage::url($model->image_path) : null,
            isAvailable: (bool) $model->is_available,
            // Assuming relationship 'options' is loaded
            options: $model->options->map(fn($opt) => [
                'id' => $opt->id,
                'name' => $opt->name,
                'price_adjustment' => (float) $opt->price_adjustment,
                'formatted_adjustment' => ($opt->price_adjustment > 0 ? '+' : '') . number_format((float)$opt->price_adjustment, 0)
            ])->toArray()
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
