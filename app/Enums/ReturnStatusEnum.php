<?php

namespace App\Enums;

enum ReturnStatusEnum: string
{
    case RETURNED = 'returned';
    case NOT_RETURNED = 'not_returned';

    // public function label(): string
    // {
    //     return match ($this) {
    //         self::RETURNED => 'Returned',
    //         self::NOT_RETURNED => 'Not Returned',
    //     };
    // }
}
