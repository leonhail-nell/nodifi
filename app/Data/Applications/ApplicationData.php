<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use DateTimeImmutable;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Data;

class ApplicationData extends Data
{
    public function __construct(
        public int $id,
        public string $guid,
        public string $user,
        public string $ownerFirstname,
        public string $ownerLastname,
        public string $name,
        public string $type,
        public string $referralType,
        public bool $edited,
        public ApplicationStatus $status,
        public ApplicationStage $stage,
        public ApplicationTarget $target,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
        public ?DateTimeImmutable $archivedAt = null,
        public ?DateTimeImmutable $submittedToAssisterAt = null,
        public ?DateTimeImmutable $submittedToLenderAt = null,
        public ?DateTimeImmutable $settledAt = null,
        public ?AssisterSubmissionData $activeAssisterSubmission = null,
        public ?LenderSubmissionData $activeLenderSubmission = null,
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        return new self(
            $application->id,
            $application->guid,
            $application->owner?->username ?: '',
            $application->owner?->first_name ?: '',
            $application->owner?->last_name ?: '',
            $application->applicationName() ?: sprintf('Application #%s', $application->id),
            $application->applicationType() ?: 'No Loan Type',
            $application->getSalesforceReferralTypeAttribute(),
            boolval($application->edited),
            $application->status ?: ApplicationStatus::draft(),
            $application->stage ?: ApplicationStage::active(),
            $application->target ?: ApplicationTarget::other(),
            $application->created_at ?: Date::create(1970),
            $application->updated_at ?: Date::create(1970),
            $application->archived_at,
            $application->submitted_to_assister_date,
            $application->submitted_to_lender_date,
            $application->settlement_date,
            $application->assisterSubmissions->where('active', 1)->isNotEmpty()
                ? AssisterSubmissionData::from($application->assisterSubmissions->where('active', 1)->first())
                : null,
            $application->lenderSubmissions->where('active', 1)->isNotEmpty()
                ? LenderSubmissionData::from($application->lenderSubmissions->where('active', 1)->first())
                : null
        );
    }
}
