<?php

namespace App\Enums;

enum DeliveryStatus: string
{
    case Assigned = 'assigned';
    case PickedUp = 'picked_up';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Assigned => 'Assignée',
            self::PickedUp => 'Récupérée',
            self::InTransit => 'En transit',
            self::Delivered => 'Livrée',
            self::Failed => 'Échouée',
        };
    }
}
