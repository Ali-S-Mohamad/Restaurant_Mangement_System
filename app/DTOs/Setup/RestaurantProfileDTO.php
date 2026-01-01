<?php

declare(strict_types=1);

namespace App\DTOs\Setup;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Http\UploadedFile;

/**
 * Class RestaurantProfileDTO
 * Carries data for updating restaurant branding (Step 1 of Wizard).
 */
final readonly class RestaurantProfileDTO implements Arrayable
{
    public function __construct(
        public ?string $name = null,
        public ?UploadedFile $logo = null,
        public ?string $primaryColor = null,
        public ?string $whatsappNumber = null
    ) {}

    public static function fromValidatedData(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            logo: $data['logo'] ?? null,
            primaryColor: $data['primary_color'] ?? null,
            whatsappNumber: $data['whatsapp_number'] ?? null
        );
    }

    public function toUpdateArray(): array
    {
        // Remove nulls so we don't overwrite existing data with null
        return array_filter([
            'name' => $this->name,
            'primary_color' => $this->primaryColor,
            'whatsapp_number' => $this->whatsappNumber,
        ], fn($v) => !is_null($v));
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
