<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LoanRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $applicationGuid,
        public readonly ?string $description,
        public readonly ?string $assignedTo,
        public readonly ?ProductType $productType,
        public readonly ?string $lender,
        public readonly ?CarbonInterface $startDate,
        public readonly ?CarbonInterface $maturityDate,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $loan = $application->loanOrFail();

        return new self(
            id: $loan->id,
            applicationGuid: $application->guid,
            description: $loan->applicationOrFail()->display_description,
            assignedTo: $application->owner?->name,
            productType: ProductType::tryFromLoanOrDefault($loan),
            lender: $loan->lender_name,
            startDate: $loan->application?->settlement_date,
            maturityDate: $loan->maturity_date,
        );
    }
}
