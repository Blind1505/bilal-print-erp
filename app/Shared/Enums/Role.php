<?php

declare(strict_types=1);

namespace App\Shared\Enums;

enum Role: string
{
    case OWNER = 'OWNER';
    case ADMIN = 'ADMIN';
    case OPERATOR = 'OPERATOR';
    case GUDANG = 'GUDANG';
}