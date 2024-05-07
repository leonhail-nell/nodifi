<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\AppLoanType;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicationListData extends Data
{
    public function __construct(
        public string $id,
        public string $guid,
        public string $ownerUsername,
        public string $ownerFirstName,
        public string $ownerLastName,
        public string $ownerName,
        public string $name,
        public ?AppLoanType $type,
        public ?ApplicationType $applicationType,
        public bool $isCommercial,
        public string $referralType,
        public string $referralNumber,
        public string $activeLender,
        public bool $edited,
        public ApplicationStatus $status,
        public ApplicationStage $stage,
        public ?ApplicationTarget $target,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
        public ?DateTimeImmutable $archivedAt,
        public ?DateTimeImmutable $submittedToAssisterAt,
        public ?DateTimeImmutable $submittedToLenderAt,
        public ?DateTimeImmutable $settledAt,
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        return new static(
            $application->id,
            $application->guid,
            $application->owner?->username ?: '',
            $application->owner?->first_name ?: '',
            $application->owner?->last_name ?: '',
            $application->owner?->name ?: '',
            $application->applicationName() ?: sprintf('Application #%s', $application->id),
            $application->calculation?->app_loan_type,
            $application->calculation?->application_type,
            $application->isCommercial(),
            $application->getSalesforceReferralTypeAttribute(),
            $application->getActiveAssisterSubmission()?->referralNumber ?: '',
            $application->getActiveLenderSubmission()?->lender?->slug ?: '',
            boolval($application->edited),
            $application->status ?: ApplicationStatus::draft(),
            $application->stage ?: ApplicationStage::active(),
            $application->target,
            $application->created_at,
            $application->updated_at,
            $application->archived_at,
            $application->submitted_to_assister_date,
            $application->submitted_to_lender_date,
            $application->settlement_date,
        );
    }
}
