<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class FinancialSituationCheck extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $dataSource;

    public ?string $referenceNumber;
}
