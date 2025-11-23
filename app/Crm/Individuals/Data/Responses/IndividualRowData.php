<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Individual;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IndividualRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $phone,
        public readonly ?string $email,
        /** @var string[] $roles */
        public readonly array $roles,
        public readonly ?CarbonInterface $createdAt,
        public readonly ?CarbonInterface $updatedAt,
        public readonly int $totalApplications,
        public readonly int $applicationsWon,
        public readonly bool $isArchived,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            name: $individual->display_name,
            phone: $individual->phone?->formatted(),
            email: $individual->email,
            // TODO: needs clarity
            roles: [],
            createdAt: $individual->created_at,
            updatedAt: $individual->updated_at,
            totalApplications: $individual->applicationsAsApplicant()->count(),
            applicationsWon: $individual->wonApplicationsAsApplicant()->count(),
            isArchived: $individual->is_archived,
        );
    }
}
