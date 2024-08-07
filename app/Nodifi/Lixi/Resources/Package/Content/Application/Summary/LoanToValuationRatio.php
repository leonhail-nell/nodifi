<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
