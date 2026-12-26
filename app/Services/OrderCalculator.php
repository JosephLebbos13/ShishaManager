<?php

namespace App\Services;
use App\Models\Pricing;

class OrderCalculator
{
    public function calculate(array $items, int $charcoalQuantity, int $extraHeadQuantity, bool $hasDelivery): array
    {
        $pricing = Pricing::first();

        $shishaPrice = (int) $pricing->shisha_price;
        $charcoalPrice = (int) $pricing->charcoal_price;
        $extraHeadPrice = (int) $pricing->extra_head_price;
        $deliveryFee = $hasDelivery
            ? (int) $pricing->delivery_fee
            : 0;
        $shishaQuantity = array_sum(array_column($items, 'quantity'));
        $shishaTotal = $shishaQuantity * $shishaPrice;
        $charcoalTotal = $charcoalQuantity * $charcoalPrice;
        $extraHeadTotal = $extraHeadQuantity * $extraHeadPrice;
        $total = $shishaTotal + $charcoalTotal + $extraHeadTotal + $deliveryFee;
        return [
            'shisha_quantity' => $shishaQuantity,
            'shisha_total' => $shishaTotal,
            'shisha_unit_price' => $shishaPrice,

            'charcoal_quantity' => $charcoalQuantity,
            'charcoal_total' => $charcoalTotal,
            'charcoal_unit_price' => $charcoalPrice,

            'extra_head_quantity' => $extraHeadQuantity,
            'extra_head_total' => $extraHeadTotal,
            'extra_head_unit_price' => $extraHeadPrice,

            'delivery_fee' => $deliveryFee,
            'total_lbp' => $total,
        ];
    }
}