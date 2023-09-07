<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\DataTransferObjects\Applicant;
use App\Documents\DataTransferObjects\Broker;
use App\Documents\Document\Document;
use App\Documents\Enums\Template;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

class PrivacyDisclosure extends Document
{
    protected Template $template = Template::PrivacyDisclosure;

    public function __construct(
        public Broker $broker,
        public Applicant $applicant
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
            'broker_trading_name' => $this->broker->tradingName ?? $this->broker->name,
            'broker_trust_name' => $this->broker->trust,
            'customer_name' => $this->applicant->name,
        ];
    }
    public static function forDirect(Person $person, Partner $partner, Relationship $relationship): self
    {
        return new static(
            broker: Broker::fromPartner($partner, $relationship),
            applicant: Applicant::fromPrivacyDisclosure($person->privacyDisclosure)
        );
    }

    public static function forAssister(Person $person): self
    {
        return new static(
            broker: Broker::forAssister(),
            applicant: Applicant::fromPrivacyDisclosure($person->privacyDisclosure)
        );
    }
}
