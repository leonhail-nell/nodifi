<?php

declare(strict_types=1);

namespace App\MyCRM\Requests;

use App\Enums\MyCRM\Engagement\EntityPartyType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use Saloon\Contracts\Body\HasBody;

class CreateEntityAssetFinanceEngagement extends CreateAssetFinanceEngagementRequest implements HasBody
{
    public function __construct(
        string $applicationTitle,
        string $applicationId,
        string $applicationGuid,
        private string $entityName,
        private EntityPartyType $entityPartyType,
        ?string $userId = null,
    ) {
        parent::__construct(
            applicationTitle: $applicationTitle,
            applicationId: $applicationId,
            applicationGuid: $applicationGuid,
            userId: $userId,
        );
    }

    public static function fromApplication(Application $application): static
    {
        $business = $application->primaryBusiness();

        return new static(
            applicationTitle: $application->calculation
                ? "{$application->calculation->application_type} - {$application->calculation->application_name}"
                : '',
            applicationId: $application->id,
            applicationGuid: $application->guid,
            entityName: $business->name ?: '',
            entityPartyType: Kinds\Business::tryFrom($business->kind_id)?->toMyCRM() ?: EntityPartyType::Unknown,
        );
    }

    public function resolveEndpoint(): string
    {
        return '/contact/engagement/asset-finance/entity';
    }

    public function defaultBody(): array
    {
        return [
            'Title' => $this->applicationTitle,
            'NodifiApplicationId' => $this->applicationId,
            'NodifiApplicationGuid' => $this->applicationGuid,
            'Entity' => [
                'Name' => $this->entityName,
                'PartyType' => $this->entityPartyType->value,
            ],
        ];
    }
}
