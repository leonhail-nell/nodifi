<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Macquarie\Enum\CreditOption;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject implements BuildsFromAttributes
{
    public ?YesNo $repaymentAffordability;

    public ?CreditOption $creditOption;

    public ?YesNo $loanStatement;

    public ?string $financialReference;

    public ?string $accountReference;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'repaymentAffordability' => YesNo::tryFrom($lender['repaymentAffordability'] ?? null),
            'creditOption' => CreditOption::tryFrom($lender['creditOption'] ?? null),
            'loanStatement' => YesNo::tryFrom($lender['loanStatement'] ?? null),
            'financialReference' => $lender['financialReference'] ?? null,
            'accountReference' => $lender['accountReference'] ?? null,
        ]);
    }

    /**
     * This method should return only the lender-specific fields, and
     * not fields that are resolved from other fields on the model.
     */
    public function toArray(): array
    {
        return [
            'repaymentAffordability' => (string) $this->repaymentAffordability,
            'creditOption' => (string) $this->creditOption,
            'loanStatement' => (string) $this->loanStatement,
            'financialReference' => (string) $this->financialReference,
            'accountReference' => (string) $this->accountReference,
        ];
    }
}
