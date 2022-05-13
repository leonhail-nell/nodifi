<?php

namespace App\Nodifi\Lixi\Resources\Package\CreditAssessment;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DecisionScore extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Party;

    public ?string $recommendation;

    public ?float $score;
}
