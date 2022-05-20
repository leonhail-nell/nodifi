<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;

class LoanToValuationRatio extends LixiDataTransferObject
{
    use UniquelyIdentified;

    /** @var float|int|null */
    public $applicationLVR;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\LoanToValuationRatio\ContributingValuation[]|null */
    public ?array $contributingValuation;

    /** @var float|int|null */
    public $peakDebtLVR;
}
