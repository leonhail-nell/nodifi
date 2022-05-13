<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\NCCPStatus;
use App\Nodifi\Lixi\Enum\PrimaryPurpose\LoanPurpose;
use App\Nodifi\Lixi\Enum\RBALendingPurpose;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanPurpose extends FlexibleDataTransferObject
{
    public ?NCCPStatus $NCCPStatus;

    public ?LoanPurpose $primaryPurpose;

    public ?RBALendingPurpose $RBALendingPurpose;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'NCCPStatus' => NCCPStatus::tryFrom(data_get($parameters, 'NCCPStatus')),
            'primaryPrupose' => LoanPurpose::tryFrom(data_get($parameters, 'primaryPurpose')),
            'RBALendingPurpose' => RBALendingPurpose::tryFrom(data_get($parameters, 'RBALendingPurpose')),
        ]));
    }
}
