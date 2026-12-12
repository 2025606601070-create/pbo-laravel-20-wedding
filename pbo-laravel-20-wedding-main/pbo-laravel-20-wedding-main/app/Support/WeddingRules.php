<?php
namespace App\Support;

final class WeddingRules
{
    public static function minimumDeposit(float $total): float
    {
        return round($total * 0.30, 2);
    }
}
