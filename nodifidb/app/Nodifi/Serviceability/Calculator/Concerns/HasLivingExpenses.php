<?php

namespace App\Nodifi\Serviceability\Calculator\Concerns;

use App\Nodifi\Money\Money;

trait HasLivingExpenses
{
    public function minimumGeneralLivingApplicable(): Money
    {
        return Money::make(0);
    }

    public function minimumGeneralLivingIndividual(): Money
    {
        return Money::make(0);
    }

    public function minimumGeneralLivingJoint(): Money
    {
        return Money::make(0);
    }
}
