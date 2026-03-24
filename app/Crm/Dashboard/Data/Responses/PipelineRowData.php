<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PipelineRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $enquiryReference,
        public readonly string $dealName,
        public readonly Money $totalCommission,
        public readonly ?CarbonInterface $settlementDate,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            id: $application->id,
            enquiryReference: $application->enquiry_reference,
            dealName: $application->display_name,
            totalCommission: $application->loanOrFail()->total_commissions->removeGst(),
            settlementDate: $application->status?->isClosedWon()
                ? $application->settlement_date
                : $application->loan?->estimated_settlement,
        );
    }
}
