<?php

namespace App\Nodifi\Salesforce\DataTransferObjects\Nectar;

use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Assister;
use App\Nodifi\Money\Money;
use App\Nodifi\Salesforce\Enum\SalesforceOppLoanType;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

class SalesforceLead extends DataTransferObject
{
    public Carbon $closeDate;

    public string $guid;

    public string $id;

    public Money $loanAmount;

    public string $name;

    public SalesforceOppLoanType $opportunityLoanType;

    public string $recordType;

    public ApplicationStage $stage;

    public ApplicationStatus $status;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'closeDate' => Date::parse(Arr::get($parameters, 'closeDate')),
            'loanAmount' => Money::make(Arr::get($parameters, 'loanAmount')),
            'opportunityLoanType' => SalesforceOppLoanType::from(Arr::get($parameters, 'opportunityLoanType')),
            'stage' => ApplicationStage::from(Arr::get($parameters, 'stage')),
            'status' => ApplicationStatus::from(Arr::get($parameters, 'status')),
        ]));
    }

    public static function fromLead(Lead $lead, Assister $assister): self
    {
        return new static([
            'closeDate' => Date::now(),
            'guid' => $lead->application->guid,
            'id' => $lead->application->id,
            'loanAmount' => $lead->purchase_1_purchase_price,
            'name' => sprintf('%s %s', $lead->person_1_first_name, $lead->person_1_last_name),
            'opportunityLoanType' => $lead->salesforce_opp_loan_type,
            'recordType' => config("salesforce.{$assister->value}.recordtypes.opportunity"),
            'stage' => ApplicationStage::quoteRequired(),
            'status' => ApplicationStatus::review(),
        ]);
    }

    public function toArray(): array
    {
        return [
            'Name' => $this->name,
            'Required_Loan_Amount__c' => $this->loanAmount->toInteger(),
            'Loan_Type__c' => (string) $this->opportunityLoanType,
            'Nodifi_Application_GUID__c' => $this->guid,
            'Nodifi_Application_ID__c' => $this->id,
            'RecordTypeId' => $this->recordType,
            'StageName' => (string) $this->status,
            'Sub_Stage__c' => (string) $this->stage,
            'CloseDate' => $this->closeDate->toDateString(),
        ];
    }
}
