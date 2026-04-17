<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

use App\Crm\Data\IntroducerData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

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
        public ?CarbonInterface $lastModifiedDate = null,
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
                primaryEmail: $parameters['Accounts_Email__c'] ?? null,
                secondaryEmail: $parameters['Secondary_Accounts_Email__c'] ?? null,
                bankAccountName: $parameters['Bank_Account_Name__c'] ?? null,
                bankAccountBsb: $parameters['BSB_Number__c'] ?? null,
                bankAccountNumber: $parameters['Bank_Account_Number__c'] ?? null,
            ) : null,
            lastModifiedDate: ($date = $parameters['LastModifiedDate'] ?? null) ? Date::parse($date) : null,
        );
    }
}
