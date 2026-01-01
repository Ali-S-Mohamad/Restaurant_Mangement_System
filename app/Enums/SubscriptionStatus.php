<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Defines the possible statuses for a Restaurant Subscription.
 *
 * This backed enum handles the lifecycle of a SaaS subscription,
 * from the initial trial to active payment or cancellation.
 *
 * @enum
 */
enum SubscriptionStatus: string
{
    case TRIAL = 'trial';
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
    case CANCELLED = 'cancelled';

    /**
     * Get the displayable label for the enum case.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::TRIAL => 'Trial Period',
            self::ACTIVE => 'Active Subscription',
            self::EXPIRED => 'Expired',
            self::CANCELLED => 'Cancelled',
        };
    }

    /**
     * Get an array of all case values.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
