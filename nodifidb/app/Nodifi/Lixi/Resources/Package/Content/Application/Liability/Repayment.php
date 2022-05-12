<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Resources\Repayment as BaseRepayment;

class Repayment extends BaseRepayment
{
    public ?string $principalPayment;

    public float $repaymentAmount;

    public string $repaymentFrequency;

    public ?Polar $regular;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'regular' => Polar::tryFrom(data_get($parameters, 'regular')),
        ]));
    }
}
