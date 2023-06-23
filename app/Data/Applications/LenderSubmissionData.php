<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use DateTimeImmutable;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Data;

class LenderSubmissionData extends Data
{
    public function __construct(
        public int $id,
        public int $applicationId,
        public int $lenderId,
        public bool $active,
        public LenderSubmissionStatus $status,
        public string $externalReference,
        public LenderData $lender,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }

    public static function fromLenderSubmission(LenderSubmission $lenderSubmission): self
    {
        return new self(
            $lenderSubmission->id,
            $lenderSubmission->application_id,
            $lenderSubmission->lender_id,
            $lenderSubmission->active === 1,
            $lenderSubmission->status ?: LenderSubmissionStatus::lenderSubmissionDispatched(),
            $lenderSubmission->external_reference ?: '',
            LenderData::from($lenderSubmission->lender),
            $lenderSubmission->created_at ?: Date::create(1970),
            $lenderSubmission->updated_at ?: Date::create(1970)
        );
    }
}
