<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Data\LenderData;
use App\Enums\Applications\ListProduct;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationRowData extends Data
{
    public function __construct(
        public string $id,
        public string $guid,
        public ?string $enquiryReference,
        public string $name,
        public ?UserData $owner,
        public ?LenderData $lender,
        public ?ListProduct $product,
        public string $statusStage,
        public Money $requiredLoanAmount,
        public bool $isCoPilot,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            $application->id,
            $application->guid,
            $application->enquiry_reference,
            $application->display_name,
            UserData::tryFrom($application->owner),
            LenderData::tryFrom($application->loan?->actualLender),
            ListProduct::fromApplication($application),
            sprintf('%s • %s', $application->status?->label ?: '-', $application->stage?->label ?: '-'),
            Money::make($application->loan?->actual_required_loan_amount),
            $application->isCoPilot(),
            $application->created_at,
            $application->updated_at
        );
    }
}
