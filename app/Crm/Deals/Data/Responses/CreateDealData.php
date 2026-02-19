<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CreateDealData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $guid,
        public readonly ?ApplicationFormType $applicationType,
        public readonly ?ApplicationStatus $status,
        public readonly ?string $ownerName,
        public readonly ?string $groupName,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $application->load([
            'people.parentParts',
            'businesses.parentParts',
        ]);

        return new self(
            id: $application->id,
            guid: $application->guid,
            applicationType: $application->application_form_type,
            status: $application->status,
            ownerName: $application->owner?->name,
            groupName: $application->group?->name,
        );
    }
}
