<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\LenderData;
use App\Data\UserListData;
use App\Enablement\Enums\SubmitViaApiStatus;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use DateTimeImmutable;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LenderSubmissionData extends Data
{
    public function __construct(
        public string $id,
        public ?UserListData $owner,
        public ?UserListData $submittedBy,
        public string $applicationId,
        public string $lenderId,
        public bool $active,
        public LenderSubmissionStatus $status,
        public SubmitViaApiStatus $statusLabel,
        public string $externalReference,
        public ?string $systemSubmissionReference,
        public ?string $lenderPortalLink,
        public array $submissionResponse,
        public LenderData $lender,
        public ?string $failureReason,
        public ?string $humanReadableError,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {}

    public static function fromLenderSubmission(LenderSubmission $lenderSubmission): self
    {
        return new self(
            $lenderSubmission->id,
            $lenderSubmission->owner,
            $lenderSubmission->submitted_by,
            $lenderSubmission->application_id,
            $lenderSubmission->lender_id,
            $lenderSubmission->active === 1,
            $lenderSubmission->status ?: LenderSubmissionStatus::lenderSubmissionDispatched(),
            $lenderSubmission->status?->toStatusLabel() ?: SubmitViaApiStatus::Processing,
            $lenderSubmission->external_reference ?: '',
            $lenderSubmission->external_identifier,
            $lenderSubmission->direct_application_link ?? $lenderSubmission->lender_portal_link,
            $lenderSubmission->submission_response,
            LenderData::from($lenderSubmission->lender),
            $lenderSubmission->failure_reason,
            $lenderSubmission->human_readable_error,
            $lenderSubmission->created_at,
            $lenderSubmission->updated_at,
        );
    }
}
