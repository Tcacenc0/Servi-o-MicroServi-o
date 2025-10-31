<?php
namespace App\Services;

class DiscountCalculatorService
{
    public function calculate(float $basePrice, string $userLevel): float
    {
        if ($userLevel === 'vip') {
            return $basePrice * 0.90; // 10% de desconto
        }
        return $basePrice; // sem desconto
    }
}