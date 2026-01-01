<?php

declare(strict_types=1);

namespace App\DTOs\Onboarding;

use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Carbon;

/**
 * Class TenantResponseDTO
 *
 * Represents the public-facing data after a successful registration.
 * Hides internal IDs where necessary and formats dates.
 */
final readonly class TenantResponseDTO implements Arrayable
{
    public function __construct(
        public int $userId,
        public string $ownerName,
        public string $email,
        public int $restaurantId,
        public string $restaurantName,
        public string $restaurantSlug,
        public string $subscriptionStatus,
        public Carbon $trialEndsAt,
        public string $accessToken
    ) {}

    /**
     * Factory method to create DTO from Domain Models.
     *
     * @param User $user
     * @param Restaurant $restaurant
     * @param Subscription $subscription
     * @param string $token
     * @return self
     */
    public static function fromModels(User $user, Restaurant $restaurant, Subscription $subscription, string $token): self
    {
        return new self(
            userId: $user->id,
            ownerName: $user->name,
            email: $user->email,
            restaurantId: $restaurant->id,
            restaurantName: $restaurant->name,
            restaurantSlug: $restaurant->slug,
            subscriptionStatus: $subscription->status->value,
            trialEndsAt: $subscription->trial_ends_at,
            accessToken: $token
        );
    }

    public function toArray(): array
    {
        return [
            'user' => [
                'id' => $this->userId,
                'name' => $this->ownerName,
                'email' => $this->email,
            ],
            'restaurant' => [
                'id' => $this->restaurantId,
                'name' => $this->restaurantName,
                'slug' => $this->restaurantSlug,
            ],
            'subscription' => [
                'status' => $this->subscriptionStatus,
                'trial_ends_at' => $this->trialEndsAt->toIso8601String(),
            ],
            'access_token' => $this->accessToken,
        ];
    }
}
