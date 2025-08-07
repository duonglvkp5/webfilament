<?php

namespace App\Enums;

enum LoanTypeEnum: string
{
    case EXPIRED = 'expired';
    case BORROWED = 'borrowed';
    case RETURNED = 'returned';

    // public function label(): string
    // {
    //     return match ($this) {
    //         self::EXPIRED => 'Expired',
    //         self::BORROWED => 'Borrowed',
    //         self::RETURNED => 'Returned',
    //     };
    // }
}
