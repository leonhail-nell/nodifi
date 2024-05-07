<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\AssisterSubmission;
use DateTimeImmutable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AssisterSubmissionData extends Data
{
    public function __construct(
        public string $id,
        public string $applicationId,
        public string $assisterId,
        public bool $active,
        public string $number,
        public AssisterData $assister,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {
    }

    public static function fromAssisterSubmission(AssisterSubmission $assisterSubmission): self
    {
        return new self(
            $assisterSubmission->id,
            $assisterSubmission->application_id,
            $assisterSubmission->assister_id,
            $assisterSubmission->active === 1,
            $assisterSubmission->external_data['sf-application-number'] ?? '',
            AssisterData::from($assisterSubmission->assister),
            $assisterSubmission->created_at,
            $assisterSubmission->updated_at,
        );
    }
}
