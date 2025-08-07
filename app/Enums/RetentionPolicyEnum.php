<?php

namespace App\Enums;

enum RetentionPolicyEnum: string {
    case SHORTTERM = 'short_term';
    case LONGTERM = 'long_term';
}