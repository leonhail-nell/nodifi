<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FinancialSituationCheck extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $dataSource;

    public ?string $referenceNumber;
}
