<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Data\Data;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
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
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public readonly ?CarbonInterface $startDate,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public readonly ?CarbonInterface $maturityDate,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return self::fromLoan($application->loanOrFail());
    }

    public static function fromLoan(Loan $loan): self
    {
        return new self(
            id: $loan->id,
            applicationGuid: $loan->applicationOrFail()->guid,
            description: $loan->applicationOrFail()->display_description,
            assignedTo: $loan->application?->owner?->name,
            productType: ProductType::tryFromLoanOrDefault($loan),
            lender: $loan->lender_name,
            startDate: $loan->application?->settlement_date,
            maturityDate: $loan->maturity_date,
        );
    }
}
