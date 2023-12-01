<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\NowFinance\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\NowFinance\Enum\AdditionalLoanPurpose;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject implements BuildsFromAttributes
{
    public ?Money $additionalLoanAmount;

    public ?AdditionalLoanPurpose $additionalLoanPurpose;

    public ?string $additionalDescription;

    public ?string $otherLoanPurposeDescription;

    public static function fromAttribute(mixed $lender, array $parameters): self
    {
        return new static([
            'additionalLoanAmount' => Money::make($lender['additionalLoanAmount'] ?? null),
            'additionalLoanPurpose' => AdditionalLoanPurpose::tryFrom($lender['additionalLoanPurpose'] ?? ''),
            'additionalDescription' => $lender['additionalDescription'] ?? null,
            'otherLoanPurposeDescription' => $lender['otherLoanPurposeDescription'] ?? null,
        ]);
    }

    public function toArray(): array
    {
        return [
            'additionalLoanAmount' => $this->additionalLoanAmount->toInteger(),
            'additionalLoanPurpose' => (string) $this->additionalLoanPurpose,
            'additionalDescription' => $this->additionalDescription,
            'otherLoanPurposeDescription' => (string) $this->otherLoanPurposeDescription,
        ];
    }
}
