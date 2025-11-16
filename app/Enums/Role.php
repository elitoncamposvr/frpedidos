<?php

namespace App\Enums;

enum Role: string
{
    case SELLER = 'seller';
    case STOCKIST = 'stockist';
    case MANAGER = 'manager';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
