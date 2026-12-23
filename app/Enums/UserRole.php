<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Pharmacist = 'pharmacist';
    case Courier = 'courier';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Customer => 'Client',
            self::Pharmacist => 'Pharmacien',
            self::Courier => 'Livreur',
            self::Admin => 'Administrateur',
        };
    }
}
