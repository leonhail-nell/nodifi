<?php

declare(strict_types=1);

namespace App\MyCRM\Requests;

use App\Models\Application\Application;
use Saloon\Contracts\Body\HasBody;

class CreateIndividualAssetFinanceEngagement extends CreateAssetFinanceEngagementRequest implements HasBody
{
    public function __construct(
        string $applicationTitle,
        string $applicationId,
        string $applicationGuid,
        private string $applicantTitle,
        private string $firstName,
        private string $lastName,
        private string $mobilePhone,
        private string $preferredName,
        private string $dateOfBirth,
        private string $email,
        private string $gender,
        ?string $userId = null,
    ) {
        parent::__construct(
            applicationTitle: $applicationTitle,
            applicationId: $applicationId,
            applicationGuid: $applicationGuid,
            userId: $userId
        );
    }

    public static function fromApplication(Application $application): static
    {
        return new static(
            applicationTitle: "{$application->lead->application_type} - {$application->lead->loan_type}",
            applicationId: $application->id,
            applicationGuid: $application->guid,
            email: $application->lead->person_1_email ?: '',
            gender: 'Unknown',
            firstName: $application->lead->person_1_first_name ?: '',
            lastName: $application->lead->person_1_last_name ?: '',
            mobilePhone: $application->lead->person_1_mobile ?: '',
            preferredName: $application->lead->leadName ?: '',
            dateOfBirth: '1970-01-01',
            applicantTitle: '',
        );
    }

    public function resolveEndpoint(): string
    {
        return '/contact/engagement/asset-finance/person';
    }

    public function defaultBody(): array
    {
        return [
            'Title' => $this->applicationTitle,
            'NodifiApplicationId' => $this->applicationId,
            'NodifiApplicationGuid' => $this->applicationGuid,
            'ContactGroup' => [
                'Persons' => [[
                    'Email' => $this->email,
                    'Gender' => $this->gender,
                    'Firstname' => $this->firstName,
                    'LastName' => $this->lastName,
                    'MobilePhone' => $this->mobilePhone,
                    'PreferredName' => $this->preferredName,
                    'DateOfBirth' => $this->dateOfBirth,
                    'Title' => $this->applicantTitle,
                ]],
            ],
        ];
    }
}
