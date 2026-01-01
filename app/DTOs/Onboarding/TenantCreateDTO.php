<?php

declare(strict_types=1);

namespace App\DTOs\Onboarding;

use Illuminate\Contracts\Support\Arrayable;

/**
 * Class TenantCreateDTO
 *
 * A strictly-typed, immutable object for carrying the necessary data to register a new Tenant.
 * Decouples the Service layer from the HTTP Request.
 */
final readonly class TenantCreateDTO implements Arrayable
{
    /**
     * @param string $restaurantName The display name of the restaurant.
     * @param string $ownerName The full name of the owner.
     * @param string $email The owner's email address (login credential).
     * @param string $password The raw password (to be hashed in service).
     * @param string $phone The contact number (WhatsApp).
     */
    public function __construct(
        public string $restaurantName,
        public string $ownerName,
        public string $email,
        public string $password,
        public string $phone,
    ) {}

    /**
     * Factory method to create DTO from validated request data.
     *
     * @param array<string, mixed> $validatedData
     * @return self
     */
    public static function fromValidatedData(array $validatedData): self
    {
        return new self(
            restaurantName: $validatedData['restaurant_name'],
            ownerName: $validatedData['owner_name'],
            email: $validatedData['email'],
            password: $validatedData['password'],
            phone: $validatedData['phone']
        );
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
