<?php

declare(strict_types=1);

namespace App\Data\Applications\Customer;

use App\Data\Data;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Money\Money;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicationData extends Data
{
    public function __construct(
        public string $id,
        public string $guid,
        public string $loanDescription,
        public Money $requiredLoanAmount,
        public ?ProductType $productType,
        public bool $locked,
        public ApplicationStatus $status,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            id: $application->id,
            guid: $application->guid ?: '',
            loanDescription: $application->loan?->description ?? '',
            requiredLoanAmount: Money::make($application->loan?->actual_required_loan_amount),
            productType: $application->loan?->product_type ?: ProductType::defaultForApplication($application),
            locked: $application->fact_find_locked,
            status: $application->status ?: ApplicationStatus::draft(),
            createdAt: $application->created_at,
            updatedAt: $application->updated_at,
        );
    }
}
