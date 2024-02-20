<?php

namespace App\Nodifi\Serviceability\Calculator\Hems\Scales;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;

abstract class Lookup
{
    use Makeable;

    protected Money $combinedNetIncome;

    protected State $state;

    protected ?array $criteria;

    public function __construct(
        Money $combinedNetIncome,
        State $state,
        ?array $criteria = [],
    ) {
        $this->combinedNetIncome = $combinedNetIncome;
        $this->state = $state;
        $this->criteria = $criteria;
    }

    abstract public function applicable(): bool;
}
