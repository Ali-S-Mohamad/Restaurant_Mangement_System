<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Defines the possible roles for a User within the system.
 *
 * This backed enum provides type-safe, expressive constants for user authorization,
 * differentiating between system admins, restaurant owners, and staff members.
 *
 * @enum
 */
enum UserRole: string
{
    case ADMIN = 'admin';
    case OWNER = 'owner';
    case STAFF = 'staff';

    /**
     * Get the displayable label for the enum case.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'System Administrator',
            self::OWNER => 'Restaurant Owner',
            self::STAFF => 'Restaurant Staff',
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
