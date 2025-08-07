<?php

namespace App\Enums;

enum DocumentStatusEnum: string
{
    case AVAILABLE = 'available';
    case BORROWED = 'borrowed';
    case LOST = 'lost';

    // public function label(): string
    // {
    //     return match ($this) {
    //         self::AVAILABLE => 'Available',
    //         self::BORROWED => 'Borrowed',
    //         self::LOST => 'Lost',
    //     };
    // }
}
