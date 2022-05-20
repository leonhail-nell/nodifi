<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class FinancialSituationCheck extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $dataSource;

    public ?string $referenceNumber;
}
