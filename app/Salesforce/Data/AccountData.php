<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

use App\Crm\Data\IntroducerData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;

final readonly class AccountData
{
    public function __construct(
        public string $id,
        public ?int $ownerId,
        public ?int $brokerGroupId,
        public ?string $brokerGroupName,
        public ?int $mycrmId,
        public ?string $email,
        public ?string $entityType,
        public ?string $phone,
        public ?string $name,
        public ?string $companyName,
        public ?string $abn,
        public ?string $acn,
        public ?string $nodifiId = null,
        public ?IntroducerData $introducer = null,
    ) {}

    public static function fromArray(array $parameters): static
    {
        $isIntroducer = (bool) ($parameters['IsIntroducer__c'] ?? false);

        return new self(
            id: $parameters['Id'] ?? null,
            ownerId: ($ownerId = $parameters['Owner']['NodifiUserId__c'] ?? null) ? (int) $ownerId : null,
            brokerGroupId: ($brokerGroupId = $parameters['Owner']['BrokerGroupId__c'] ?? null) ? (int) $brokerGroupId : null,
            brokerGroupName: $parameters['OwnerBrokerGroup__c'] ?? null,
            mycrmId: ($mycrmId = $parameters['MyCRM_ID__c'] ?? null) ? (int) $mycrmId : null,
            email: $parameters['Email__c'] ?? null,
            entityType: $parameters['EntityType__c'] ?? null,
            phone: $parameters['Phone'] ?? null,
            name: $parameters['AccountName__c'] ?? null,
            companyName: $parameters['BusinessName__c'] ?? null,
            abn: $parameters['ABN__c'] ?? null,
            acn: $parameters['ACN__c'] ?? null,
            nodifiId: $parameters['NodifiID__c'] ?? null,
            introducer: $isIntroducer ? new IntroducerData(
                agreementType: IntroducerAgreementType::fromSalesforce($parameters['AgreementType__c'] ?? null),
                category: IntroducerCategory::tryFrom($parameters['Referral_Categories__c'] ?? ''),
                otherCategory: null,
                primaryEmail: $parameters['Email__c'] ?? null,
                secondaryEmail: null,
                bankAccountName: null,
                bankAccountBsb: null,
                bankAccountNumber: null,
            ) : null,
        );
    }
}
