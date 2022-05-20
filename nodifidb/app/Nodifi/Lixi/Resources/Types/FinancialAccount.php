<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FinancialInstitution;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount\BranchDomicile;

class FinancialAccount extends LixiDataTransferObject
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
