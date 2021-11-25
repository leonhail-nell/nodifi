<?php

namespace App\Nodifi\Lenders\Traits;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;

trait NowFinance
{
    public function getComparisonRate($termInMonths, $monthlyPayment, $amountFinance, $balloon)
    {
        return round(ProxyHelpers::RATE($termInMonths, $monthlyPayment, $amountFinance, $balloon)*12 *100, 2);
    }
}