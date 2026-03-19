<?php

declare(strict_types=1);

namespace App\Crm\Data\Responses;

use App\Data\Data;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $guid,
        public readonly string $enquiryReference,
        public readonly ?string $description,
        public readonly ?string $assignedTo,
        public readonly ?ApplicationStatus $status,
        public readonly ?string $lender,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public readonly ?CarbonInterface $lastUpdated,
        public readonly ?ProductType $productType,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            id: $application->id,
            guid: $application->guid,
            enquiryReference: $application->enquiry_reference ?? '',
            description: $application->display_description,
            assignedTo: $application->owner?->name,
            status: $application->status,
            lender: $application->loan?->lender_name,
            lastUpdated: $application->updated_at,
            productType: $application->loan?->product_type ?: ProductType::defaultForApplication($application),
        );
    }
}
