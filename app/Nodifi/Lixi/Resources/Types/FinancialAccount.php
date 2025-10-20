<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Enum\Values\FinancialInstitution as NodifiFinancialInstitution;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FinancialInstitution;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount\BranchDomicile;
use Illuminate\Support\Str;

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
            'financial_institution' => $this->financialInstitutionName(),
            'other_institution' => $this->otherFinancialInstitutionName(),
            'bank_account_name' => $this->accountName,
            'bank_account_number' => filled($this->accountNumber)
                ? Str::limit($this->accountNumber, 18, '')
                : null,
            'bsb_number' => filled($this->BSB)
                ? Str::limit($this->BSB, 18, '')
                : null,
        ];
    }

    public function financialInstitutionName(): ?string
    {
        $financialInstitution = $this->financialInstitution?->toNodifi();

        return filled($financialInstitution)
            ? (string) (NodifiFinancialInstitution::tryFromNull($financialInstitution)?->value ?: NodifiFinancialInstitution::other()->value)
            : null;
    }

    public function otherFinancialInstitutionName(): ?string
    {
        $otherInstitution = filled($this->otherFIName)
            && ($this->otherFIName !== $this->financialInstitution?->value)
            && ! $this->financialInstitution?->isOther()
                ? "{$this->otherFIName} ({$this->financialInstitution})"
                : $this->otherFIName;

        return $otherInstitution ?: null;
    }
}
