<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\NccpStatus;
use App\Nodifi\Lixi\Enum\PrimaryPurposeLoanPurpose;
use App\Nodifi\Lixi\Enum\RbaLendingPurpose;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanPurpose extends FlexibleDataTransferObject
{
    public ?NccpStatus $NCCPStatus;

    public ?PrimaryPurposeLoanPurpose $primaryPurpose;

    public ?RbaLendingPurpose $RBALendingPurpose;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'NCCPStatus' => NccpStatus::tryFrom(data_get($parameters, 'NCCPStatus')),
            'primaryPurpose' =>  PrimaryPurposeLoanPurpose::tryFrom(data_get($parameters, 'primaryPurpose')),
            'RBALendingPurpose' => RbaLendingPurpose::tryFrom(data_get($parameters, 'RBALendingPurpose')),
        ]));
    }
}
