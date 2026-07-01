<?php

namespace App\Enums;

enum ExpenseCategory: string
{
    case FOOD = 'Food';
    case TRANSPORTATION = 'Transportation';
    case ENTERTAINMENT = 'Entertainment';
    case UTILITIES = 'Utilities';
    case HEALTHCARE = 'Healthcare';
    case SHOPPING = 'Shopping';
    case OTHERS = 'Others';

    /**
     * Get all categories as an array of values.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
