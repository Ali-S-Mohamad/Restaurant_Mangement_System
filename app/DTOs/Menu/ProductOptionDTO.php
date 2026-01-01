<?php

declare(strict_types=1);

namespace App\DTOs\Menu;

use Illuminate\Contracts\Support\Arrayable;

final readonly class ProductOptionDTO implements Arrayable
{
    public function __construct(
        public string $name,
        public float $priceAdjustment
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            priceAdjustment: (float) ($data['price_adjustment'] ?? 0)
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
