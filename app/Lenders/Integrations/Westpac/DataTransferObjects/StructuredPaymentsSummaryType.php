<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Loan;

final class StructuredPaymentsSummaryType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\PaymentSummaryType[]|null */
    public ?array $structurePaymentSummary;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'structurePaymentSummary' => [
                PaymentSummaryType::fromLoan($loan),
            ],
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray(), except: [
            'StructurePaymentSummary',
        ]));
    }
}
