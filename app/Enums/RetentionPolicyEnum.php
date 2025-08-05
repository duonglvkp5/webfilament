<?php

namespace App\Enums;

enum UserStatusEnum: string {
    case SHORTTERM = 'short_term';
    case LONGTERM = 'long_term';
}