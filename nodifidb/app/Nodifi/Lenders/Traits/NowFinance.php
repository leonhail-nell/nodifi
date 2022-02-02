<?php

namespace App\Nodifi\Lenders\Traits;

trait NowFinance
{
    public function getOriginationFeeCriteria($amount)
    {
        switch ($amount) {
            case $amount >= 5000 && $amount <= 7999:
                return 550;
            break;

            case $amount >= 8000 && $amount <= 9999:
                return 880;
            break;

            case $amount >= 10000 && $amount <= 19999:
                return 990;
            break;

            case $amount >= 20000 && $amount <= 50000:
                return 1650;
            break;

            // 50001+
            default:
                return 1990;
            break;
        }
    }

    public function getMonthlyPayment($repaymentFrequency, $repaymentAmount)
    {
        if ($repaymentFrequency == 'weekly') {
            return ($repaymentAmount * 52) / 12;
        } elseif ($repaymentFrequency == 'fortnightly') {
            return ($repaymentAmount * 26) / 12;
        }
    }
}
