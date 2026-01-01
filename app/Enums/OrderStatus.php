<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Defines the progression states of a Customer Order.
 *
 * This backed enum strictly manages the order workflow state machine,
 * ensuring orders move through logical steps (e.g., Pending -> Preparing).
 *
 * @enum
 */
enum OrderStatus: string
{
    case PENDING = 'pending';
    case PREPARING = 'preparing';
    case COMPLETED = 'completed';
    case PAID = 'paid';
    case CANCELLED = 'cancelled';

    /**
     * Get the displayable label for the enum case.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending Approval',
            self::PREPARING => 'In Kitchen',
            self::COMPLETED => 'Ready to Serve',
            self::PAID => 'Payment Received',
            self::CANCELLED => 'Order Cancelled',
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
