<?php

declare(strict_types=1);

namespace App\Documents;

use App\Data\Groups\GroupSettingsData;
use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\Broker;
use App\Documents\DataTransferObjects\Top6;
use App\Documents\Document\Document;
use App\Documents\Enums\Template;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

class CreditGuideAndQuote extends Document
{
    protected Template $template = Template::CreditGuideAndQuote;

    public function __construct(
        public Broker $broker,
        public Applicant $applicant,
        public Top6 $top6
    ) {
    }

    public function map(): array
    {
        return [
            'broker_name' => $this->broker->name,
            'broker_abn' => $this->broker->abn,
            'broker_acl' => $this->broker->acl,
            'broker_acn' => $this->broker->acn,
            'broker_aggregator_abn' => $this->broker->aggregator->abn,
            'broker_aggregator_acl' => $this->broker->aggregator->acl,
            'broker_aggregator_name' => $this->broker->aggregator->name,
            'broker_business_entity_name' => $this->broker->name,
            'broker_credit_representative_number' => $this->broker->crn,
            'broker_privacy_address' => $this->broker->address,
            'broker_privacy_email' => $this->broker->email,
            'broker_privacy_number' => $this->broker->phone,
            'broker_privacy_policy' => $this->broker->privacy,
            'broker_complaints_address' => $this->broker->address,
            'broker_complaints_email' => $this->broker->email,
            'broker_complaints_phone' => $this->broker->phone,
            'broker_trading_name' => $this->broker->tradingName ?: $this->broker->name,
            'broker_trust_name' => $this->broker->trust,
            'customer_name' => $this->applicant->name,
            'lender_1' => $this->top6->lender1->name,
            'lender_2' => $this->top6->lender2->name,
            'lender_3' => $this->top6->lender3->name,
            'lender_4' => $this->top6->lender4->name,
            'lender_5' => $this->top6->lender5->name,
            'lender_6' => $this->top6->lender6->name,
        ];
    }

    public static function forDirect(
        Person $person,
        Partner $partner,
        GroupSettingsData $settings,
        Relationship $relationship,
    ): self {
        return new static(
            broker: Broker::fromPartner($partner, $relationship),
            applicant: Applicant::fromPrivacyDisclosure($person->privacyDisclosure),
            top6: Top6::fromSettings($settings),
        );
    }

    public static function forAssister(Person $person): self
    {
        return new static(
            broker: Broker::forAssister(),
            applicant: Applicant::fromPrivacyDisclosure($person->privacyDisclosure),
            top6: Top6::forAssister(),
        );
    }
}
