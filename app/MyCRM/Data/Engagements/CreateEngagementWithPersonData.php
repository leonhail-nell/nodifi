<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Engagements;

use App\Models\Application\Application;
use App\MyCRM\Data;
use App\MyCRM\Data\Engagements\Contacts\CreatePersonData;
use App\MyCRM\Enums\Gender;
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
        return new self(
            title: "{$application->lead?->application_type} - {$application->lead?->loan_type}",
            applicationId: (int) $application->id,
            applicationGuid: (string) $application->guid,
            people: [
                new CreatePersonData(
                    email: $application->lead?->person_1_email ?: '',
                    firstName: $application->lead?->person_1_first_name ?: '',
                    middleName: '',
                    lastName: $application->lead?->person_1_last_name ?: '',
                    mobilePhone: $application->lead?->person_1_mobile ?: '',
                    preferredName: '',
                    dateOfBirth: null,
                    title: '',
                    gender: Gender::Male,
                ),
            ]
        );
    }
}
