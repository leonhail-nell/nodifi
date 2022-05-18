<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanToValuationRatio extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    /** @var float|int|null */
    public $applicationLVR;

    /** @var float|int|null */
    public $peakDebtLVR;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\LoanToValuationRatio\ContributingValuation[]|null */
    public ?array $contributingValuation;
}
