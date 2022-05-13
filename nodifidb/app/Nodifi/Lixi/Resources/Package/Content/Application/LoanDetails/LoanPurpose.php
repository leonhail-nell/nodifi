<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\NCCPStatus;
use App\Nodifi\Lixi\Enum\PrimaryPurpose\LoanPurpose as PrimaryLoanPurpose;
use App\Nodifi\Lixi\Enum\RBALendingPurpose;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LoanPurpose extends FlexibleDataTransferObject
{
    public ?NCCPStatus $NCCPStatus;

    public ?PrimaryLoanPurpose $primaryPurpose;

    public ?RBALendingPurpose $RBALendingPurpose;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'NCCPStatus' => NCCPStatus::tryFrom(data_get($parameters, 'NCCPStatus')),
            'primaryPurpose' =>  PrimaryLoanPurpose::tryFrom(data_get($parameters, 'primaryPurpose')),
            'RBALendingPurpose' => RBALendingPurpose::tryFrom(data_get($parameters, 'RBALendingPurpose')),
        ]));
    }
}
