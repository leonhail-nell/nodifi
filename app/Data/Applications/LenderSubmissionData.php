<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\LenderData;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use DateTimeImmutable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LenderSubmissionData extends Data
{
    public function __construct(
        public string $id,
        public string $applicationId,
        public string $lenderId,
        public bool $active,
        public LenderSubmissionStatus $status,
        public string $externalReference,
        public LenderData $lender,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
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
            $lenderSubmission->created_at,
            $lenderSubmission->updated_at
        );
    }
}
