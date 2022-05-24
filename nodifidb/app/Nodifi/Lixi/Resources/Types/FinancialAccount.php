<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FinancialInstitution;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount\BranchDomicile;

class FinancialAccount extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $accountName;

    public ?string $accountNumber;

    public ?string $accountTypeName;

    public ?BranchDomicile $branchDomicile;

    public ?string $BSB;

    public ?FinancialInstitution $financialInstitution;

    public ?string $otherFIName;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'financialInstitution' => FinancialInstitution::tryFrom(data_get($parameters, 'financialInstitution')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'financial_institution' => optional($this->financialInstitution)->toNodifi(),
            'other_institution' => $this->otherFIName ?: null,
            'bank_account_name' => $this->accountName,
            'bank_account_number' => $this->accountNumber,
            'bsb_number' => $this->BSB,
        ];
    }

    public function financialInstitutionName(): ?string
    {
        if (! $this->financialInstitution) {
            return null;
        }

        if ($this->financialInstitution->isOther()) {
            return $this->otherFIName ?: null;
        }

        return $this->financialInstitution->toNodifi();
    }
}
