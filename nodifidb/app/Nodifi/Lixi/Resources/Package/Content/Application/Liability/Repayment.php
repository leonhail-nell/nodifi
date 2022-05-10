<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Lixi\Resources\Repayment as BaseRepayment;

class Repayment extends BaseRepayment
{
    public ?string $principalPayment;

    public float $repaymentAmount;

    public string $repaymentFrequency;
}
