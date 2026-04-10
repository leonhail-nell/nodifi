<?php

declare(strict_types=1);

namespace App\Salesforce\Data;

use App\Crm\Data\IntroducerData;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Data\FullAddress;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;

final readonly class ContactData
{
    /**
     * @param  \App\Salesforce\Data\CampaignData[]  $campaigns
     */
    public function __construct(
        public string $id,
        public ?int $brokerGroupId,
        public ?string $brokerGroupName,
        public ?int $ownerId,
        public ?int $mycrmId,
        public ?string $email,
        public ?string $phone,
        public ?string $mobilePhone,
        public ?string $firstName,
        public ?string $middleName,
        public ?string $lastName,
        public ?CarbonInterface $birthdate,
        public ?string $title,
        public array $campaigns,
        public bool $optedOutOfEmail = false,
        public bool $isSoleTrader = false,
        public ?string $businessName = null,
        public ?FullAddress $postalAddress = null,
        public ?FullAddress $residentialAddress = null,
        public ?CarbonInterface $abnRegistrationDate = null,
        public ?CarbonInterface $gstRegistrationDate = null,
        public ?string $preferredName = null,
        public ?string $website = null,
        public ?string $nodifiId = null,
        public ?IntroducerData $introducer = null,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['Id'] ?? '',
            brokerGroupId: ($brokerGroupId = $parameters['Owner']['BrokerGroupId__c'] ?? null) ? (int) $brokerGroupId : null,
            brokerGroupName: $parameters['OwnerBrokerGroup__c'] ?? null,
            ownerId: ($ownerId = $parameters['Owner']['NodifiUserId__c'] ?? null) ? (int) $ownerId : null,
            mycrmId: ($mycrmId = $parameters['MyCRMID__c'] ?? null) ? (int) $mycrmId : null,
            email: $parameters['Email'] ?? null,
            phone: $parameters['Phone'] ?? null,
            mobilePhone: $parameters['MobilePhone'] ?? null,
            firstName: $parameters['FirstName'] ?? null,
            middleName: $parameters['MiddleName'] ?? null,
            lastName: $parameters['LastName'] ?? null,
            birthdate: ($date = $parameters['Birthdate'] ?? '') ? Date::parse($date) : null,
            title: $parameters['Title'] ?? null,
            campaigns: array_map(CampaignData::fromArray(...), $parameters['CampaignMembers']['records'] ?? []),
            optedOutOfEmail: (bool) ($parameters['HasOptedOutOfEmail'] ?? false),
            isSoleTrader: (bool) ($parameters['SoleTrader__c'] ?? false),
            businessName: $parameters['TradingName__c'] ?? null,
            abnRegistrationDate: ($date = $parameters['Account']['ABN_Registered_Date__c'] ?? null) ? Date::parse($date) : null,
            gstRegistrationDate: ($date = $parameters['Account']['GST_Registered_Date__c'] ?? null) ? Date::parse($date) : null,
            preferredName: $parameters['PreferredName__c'] ?? null,
            website: $parameters['Website'] ?? null,
            nodifiId: $parameters['NodifiID__c'] ?? null,
            introducer: (bool) ($parameters['IsIntroducer__c'] ?? false) ? new IntroducerData(
                agreementType: IntroducerAgreementType::fromSalesforce($parameters['AgreementType__c'] ?? null),
                category: IntroducerCategory::tryFrom($parameters['Referral_Categories__c'] ?? ''),
                otherCategory: null,
                primaryEmail: $parameters['Accounts_Email__c'] ?? null,
                secondaryEmail: $parameters['Secondary_Accounts_Email__c'] ?? null,
                bankAccountName: $parameters['Bank_Account_Name__c'] ?? null,
                bankAccountBsb: $parameters['BSB_Number__c'] ?? null,
                bankAccountNumber: $parameters['Bank_Account_Number__c'] ?? null,
            ) : null,
        );
    }

    public function displayName(): string
    {
        return Arr::join(array_filter([
            $this->firstName,
            $this->middleName,
            $this->lastName,
        ]), ' ');
    }
}
