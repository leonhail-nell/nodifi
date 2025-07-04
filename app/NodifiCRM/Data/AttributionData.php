<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Enums\LeadSource;
use App\Leads\Data\UtmData;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Support\Arrayable;

final readonly class AttributionData implements Arrayable
{
    public function __construct(
        public ?string $account = null,
        public ?string $contact = null,
        public ?CarbonInterface $eventDate = null,
        public ?string $fieldInputsRawJson = null,
        public ?Form $form = null,
        public ?string $introducerAccount = null,
        public ?string $introducerContact = null,
        public ?string $lead = null,
        public ?LeadSource $leadSource = null,
        public ?string $opportunity = null,
        public ?string $sourceIpAddress = null,
        public ?string $sourceWebsite = null,
        public ?UtmData $utmData = null,
        public ?string $fbclid = null,
        public ?string $gclid = null,
        public ?string $liFatId = null,
        public ?string $msclkid = null,
        public ?string $referringUrl = null,
    ) {}

    public static function fromLeadAndIntroducer(Lead $lead, ?string $introducerAccount = null, ?string $introducerContact = null): self
    {
        return new self(
            fieldInputsRawJson: json_encode($lead->toArray()) ?: null,
            form: $lead->form,
            lead: $lead->nodifi_crm_reference,
            leadSource: $lead->form?->toLeadSource(),
            utmData: UtmData::fromLead($lead),
            introducerAccount: $introducerAccount,
            introducerContact: $introducerContact,
            eventDate: $lead->created_at,
        );
    }

    public static function fromApplicationIntroducerAndOpportunity(
        Application $application,
        ?string $introducerAccount = null,
        ?string $introducerContact = null,
        ?string $opportunity = null,
    ): self {
        $lead = $application->lead;

        return new self(
            fieldInputsRawJson: json_encode($application->toArray()) ?: null,
            form: $lead?->form,
            leadSource: $lead?->form?->toLeadSource(),
            utmData: filled($lead)
                ? UtmData::fromLead($lead)
                : null,
            introducerAccount: $introducerAccount,
            introducerContact: $introducerContact,
            opportunity: $opportunity,
            eventDate: $application->created_at,
        );
    }

    public function toArray(): array
    {
        return [
            'Event_Date__c' => $this->eventDate?->toIso8601String(),
            'Account__c' => $this->account,
            'Contact__c' => $this->contact,
            'Field_Inputs_Raw_JSON__c' => $this->fieldInputsRawJson,
            'Form_Name__c' => filled($this->form)
                ? (string) $this->form->value
                : null,
            'Introducer_Account__c' => $this->introducerAccount,
            'Introducer_Contact__c' => $this->introducerContact,
            'Lead__c' => $this->lead,
            'Lead_Source__c' => filled($this->leadSource)
                ? (string) $this->leadSource->value
                : null,
            'Opportunity__c' => $this->opportunity,
            'Source_IP_Address__c' => $this->sourceIpAddress,
            'Source_Website__c' => $this->sourceWebsite,
            'UTM_Campaign__c' => $this->utmData?->campaign,
            'UTM_Content__c' => $this->utmData?->content,
            'UTM_Medium__c' => $this->utmData?->medium,
            'UTM_Source__c' => $this->utmData?->source,
            'UTM_Term__c' => $this->utmData?->term,
            'GCLID__c' => $this->gclid,
            'FBCLID__c' => $this->fbclid,
            'LI_Fat_ID__c' => $this->liFatId,
            'MSCLKID__c' => $this->msclkid,
            'Referring_URL__c' => $this->referringUrl,
        ];
    }
}
