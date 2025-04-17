<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\NccpStatus;
use App\Nodifi\Lixi\Enum\Occupancy;
use App\Nodifi\Lixi\Enum\PrimaryPurposeLoanPurpose;
use App\Nodifi\Lixi\Enum\RbaLendingPurpose;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class LoanPurpose extends LixiDataTransferObject
{
    public ?NccpStatus $NCCPStatus;

    public ?Occupancy $occupancy;

    public ?YesNo $ownerBuilderApplication;

    public ?PrimaryPurposeLoanPurpose $primaryPurpose;

    public ?RbaLendingPurpose $RBALendingPurpose;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'NCCPStatus' => NccpStatus::tryFrom(data_get($parameters, 'NCCPStatus')),
            'RBALendingPurpose' => RbaLendingPurpose::tryFrom(data_get($parameters, 'RBALendingPurpose')),
            'occupancy' => Occupancy::tryFrom(data_get($parameters, 'occupancy')),
            'ownerBuilderApplication' => YesNo::tryFrom(data_get($parameters, 'ownerBuilderApplication')),
            'primaryPurpose' => PrimaryPurposeLoanPurpose::tryFrom(data_get($parameters, 'primaryPurpose')),
        ]));
    }

    public function isForBusinessPurposes(): bool
    {
        return match (true) {
            is_null($this->primaryPurpose) => false,
            $this->primaryPurpose->isBusiness() => true,
            $this->primaryPurpose->isInvestmentNonResidential() => true,
            default => false,
        };
    }
}
