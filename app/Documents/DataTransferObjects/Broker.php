<?php

declare(strict_types=1);

namespace App\Documents\DataTransferObjects;

use App\Documents\Enums\Aggregator;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

readonly class Broker
{
    public function __construct(
        public string $name,
        public string $abn,
        public string $address,
        public Aggregator $aggregator,
        public string $email,
        public string $phone,
        public string $privacy,
        public ?string $trust = null,
        public ?string $tradingName = null,
        public ?string $crn = null,
        public ?string $acn = null,
        public ?string $acl = null,
    ) {
    }

    public static function fromPartner(Partner $partner, Relationship $relationship): self
    {
        return new static(
            name: $partner->Name,
            abn: $partner->Partner_ABN1__c,
            address: $partner->Full_Address__c,
            aggregator: Aggregator::LMG,
            email: $relationship->Contact_Email__c ?? 'No Email Provided',
            phone: $relationship->Contact_Mobile1__c ?? 'No Phone Provided',
            privacy: 'https://www.example.com/privacy.pdf',
            trust: '',
            tradingName: $partner->Name,
            crn: $partner->isCreditRepresentitive() ? $relationship->ACR_number__c : null,
            acl: $partner->acl()
        );
    }

    public static function forAssister(): self
    {
        return new static(
            name: 'LMG Asset Finance',
            abn: '56 756 881 314',
            address: 'Level 1, 262 Marion Road, Netley SA 5037',
            aggregator: Aggregator::Nodifi,
            email: 'assetsupport@loanmarket.com.au',
            phone: '1300 446 410',
            privacy: '',
            tradingName: 'LMG Asset Finance',
            crn: '543908',
            acn: '659 499 555'
        );
    }
}
