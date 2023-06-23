<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\AssisterSubmission;
use DateTimeImmutable;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Data;

class AssisterSubmissionData extends Data
{
    public function __construct(
        public int $id,
        public int $applicationId,
        public int $assisterId,
        public bool $active,
        public string $number,
        public AssisterData $assister,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }

    public static function fromAssisterSubmission(AssisterSubmission $assisterSubmission): self
    {
        return new self(
            $assisterSubmission->id,
            $assisterSubmission->application_id,
            $assisterSubmission->assister_id,
            $assisterSubmission->active === 1,
            $assisterSubmission->external_data['sf-application-number'] ?: '',
            AssisterData::from($assisterSubmission->assister),
            $assisterSubmission->created_at ?: Date::create(1970),
            $assisterSubmission->updated_at ?: Date::create(1970),
        );
    }
}
