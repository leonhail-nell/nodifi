<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\MyCRM\Data;
use App\MyCRM\Data\Engagements\Contacts\CreateEntityData;
use Symfony\Component\Serializer\Attribute\SerializedName;

final class CreateEngagementWithEntityData extends Data
{
    public function __construct(
        public string $title,
        #[SerializedName('nodifiApplicationId')] public int $applicationId,
        #[SerializedName('nodifiApplicationGuid')] public string $applicationGuid,
        public CreateEntityData $entity,
    ) {}

    public static function fromApplication(Application $application): static
    {
        return new self(
            title: $application->calculation
                ? "{$application->calculation->application_type} - {$application->calculation->application_name}"
                : '',
            applicationId: (int) $application->id,
            applicationGuid: (string) $application->guid,
            entity: CreateEntityData::fromBusiness($application->primaryBusiness() ?: new Business()),
        );
    }
}
