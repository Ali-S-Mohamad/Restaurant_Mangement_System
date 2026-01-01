<?php

declare (strict_types = 1);

namespace App\Services\Auth;

use App\DTOs\Onboarding\TenantCreateDTO;
use App\DTOs\Onboarding\TenantResponseDTO;
use App\Enums\SubscriptionStatus;
use App\Enums\UserRole;
use App\Models\Restaurant;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Class OnboardingService
 *
 * Handles the multi-step registration process for new tenants.
 * Optimized for database transaction atomicity and CPU efficiency.
 */
class OnboardingService
{
    /**
     * Register a new tenant and initialize their restaurant and trial subscription.
     *
     * @param TenantCreateDTO $dto
     * @return TenantResponseDTO
     * @throws Throwable
     */
    public function register(TenantCreateDTO $dto): TenantResponseDTO
    {
        // Performance Optimization: Hash password outside the transaction.
        // Hashing is CPU-intensive (Argon2id/Bcrypt); doing it inside the
        // transaction increases the time DB locks are held.
        $hashedPassword = Hash::make($dto->password);

        try {
            return DB::transaction(function () use ($dto, $hashedPassword) {
                $user = $this->createUser($dto, $hashedPassword);

                $restaurant = $this->createRestaurant($user, $dto);

                $subscription = $this->createTrialSubscription($restaurant);

                $token = $user->createToken('auth-token')->plainTextToken;

                return TenantResponseDTO::fromModels(
                    $user,
                    $restaurant,
                    $subscription,
                    $token
                );
            });
        } catch (Throwable $e) {
            Log::error("Onboarding Failure: " . $e->getMessage(), [
                'email' => $dto->email,
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Create the primary owner user record.
     *
     * @param TenantCreateDTO $dto
     * @param string $hashedPassword
     * @return User
     */
    private function createUser(TenantCreateDTO $dto, string $hashedPassword): User
    {
        return User::create([
            'name'     => $dto->ownerName,
            'email'    => $dto->email,
            'phone'    => $dto->phone,
            'password' => $hashedPassword,
            'role'     => UserRole::OWNER,
        ]);
    }

    /**
     * Create the restaurant profile linked to the user.
     *
     * @param User $user
     * @param TenantCreateDTO $dto
     * @return Restaurant
     */
    private function createRestaurant(User $user, TenantCreateDTO $dto): Restaurant
    {
        return $user->restaurant()->create([
            'name'            => $dto->restaurantName,
            'slug'            => $this->generateUniqueSlug($dto->restaurantName),
            'is_active'       => true,
            'whatsapp_number' => $dto->phone,
        ]);
    }

    /**
     * Initialize the 14-day trial subscription.
     *
     * @param Restaurant $restaurant
     * @return Subscription
     */
    private function createTrialSubscription(Restaurant $restaurant): Subscription
    {
        $now      = now();
        $trialEnd = $now->copy()->addDays(14);

        return $restaurant->subscriptions()->create([
            'status'        => SubscriptionStatus::TRIAL,
            'starts_at'     => $now,
            'ends_at'       => $trialEnd,
            'trial_ends_at' => $trialEnd,
        ]);
    }

    /**
     * Generate a URL-friendly slug.
     * Encapsulated to allow for more complex collision logic later.
     *
     * @param string $name
     * @return string
     */
    private function generateUniqueSlug(string $name): string
    {
        return Str::slug($name) . '-' . Str::lower(Str::random(4));
    }
}
