<?php

namespace App\Enums;

enum Roles: string
{
    case Admin = 'admin';
    case HR = 'hr';
    case Employee = 'employee';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::HR => 'HR Staff',
            self::Employee => 'Employee',
        };
    }
}
