<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements;

use App\Models\Application\Application;
use App\MyCRM\Data;
use App\MyCRM\Data\Engagements\Contacts\CreatePersonData;
use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Serializer\Attribute\SerializedPath;

final class CreateEngagementWithPersonData extends Data
{
    /**
     * @param  \App\MyCRM\Data\Engagements\Contacts\CreatePersonData[]  $people
     */
    public function __construct(
        public string $title,
        #[SerializedName('nodifiApplicationId')]
        public int $applicationId,
        #[SerializedName('nodifiApplicationGuid')]
        public string $applicationGuid,
        #[SerializedPath('[contactGroup][persons]')]
        public array $people,
    ) {}

    public static function fromApplication(Application $application): static
    {
        $person = $application->primaryApplicant();

        return new self(
            title: sprintf('%s - %s', $application->type, $application->loan?->loan_type ?: ''),
            applicationId: (int) $application->id,
            applicationGuid: (string) $application->guid,
            people: [
                new CreatePersonData(
                    email: $person?->email ?: '',
                    firstName: $person?->first_name ?: '',
                    middleName: $person?->middle_name ?: '',
                    lastName: $person?->last_name ?: '',
                    mobilePhone: $person?->mobile_phone ?: '',
                ),
            ]
        );
    }
}
