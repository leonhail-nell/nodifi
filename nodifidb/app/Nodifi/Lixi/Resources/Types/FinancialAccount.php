<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FinancialInstitution;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount\BranchDomicile;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FinancialAccount extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $accountName;

    public ?string $accountNumber;

    public ?string $accountTypeName;

    public ?string $BSB;

    public ?FinancialInstitution $financialInstitution;

    public ?string $otherFIName;

    public ?BranchDomicile $branchDomicile;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'financialInstitution' => FinancialInstitution::tryFrom(data_get($parameters, 'financialInstitution')),
        ]));
    }
}
