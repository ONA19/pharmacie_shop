<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CashOnDelivery = 'cash_on_delivery';
    case Card = 'card';
    case MobileMoney = 'mobile_money';

    public function label(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Paiement à la livraison',
            self::Card => 'Carte bancaire',
            self::MobileMoney => 'Mobile Money',
        };
    }
}
