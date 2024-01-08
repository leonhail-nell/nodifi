<?php

namespace App\Nodifi\Salesforce\DataTransferObjects\Nectar;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Assister;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

class SalesforceOpportunity extends DataTransferObject
{
    public CarbonInterface $closeDate;

    public string $guid;

    public string $id;

    public Money $loanAmount;

    public string $name;

    public string $opportunityLoanType;

    public string $recordType;

    public ApplicationStage $stage;

    public ApplicationStatus $status;

    public string $applicationType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'closeDate' => Date::parse(Arr::get($parameters, 'closeDate')),
            'loanAmount' => Money::make(Arr::get($parameters, 'loanAmount')),
            'stage' => ApplicationStage::from(Arr::get($parameters, 'stage')),
            'status' => ApplicationStatus::from(Arr::get($parameters, 'status')),
        ]));
    }

    public static function fromOpportunity(Application $application, Assister $assister): self
    {
        return new static([
            'closeDate' => Date::now(),
            'guid' => $application->guid,
            'id' => $application->id,
            'applicationType' => $application->applicationType(),
            'loanAmount' => $application->loan->lender_loan_amount ?? 0,
            'name' => $application->applicationName(),
            'opportunityLoanType' => $application->appLoanType(),
            'recordType' => config("salesforce.{$assister->value}.recordtypes.opportunity"),
            'stage' => $application->stage,
            'status' => $application->status,
        ]);
    }

    public function toArray(): array
    {
        return [
            'Name' => $this->name,
            'Required_Loan_Amount__c' => $this->loanAmount->toInteger(),
            'Application_Type__c' => $this->applicationType,
            'Loan_Type__c' => $this->opportunityLoanType,
            'Nodifi_Application_GUID__c' => $this->guid,
            'Nodifi_Application_ID__c' => $this->id,
            'RecordTypeId' => $this->recordType,
            'StageName' => (string) $this->status,
            'Sub_Stage__c' => (string) $this->stage,
            'CloseDate' => $this->closeDate->toDateString(),
        ];
    }
}
