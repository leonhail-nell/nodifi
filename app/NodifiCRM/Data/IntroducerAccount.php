<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Enums\AuState;
use App\Models\Application\Group;
use App\NodifiCRM\Enums\IntroducerAccountType;
use Illuminate\Contracts\Support\Arrayable;

final readonly class IntroducerAccount implements Arrayable
{
    public function __construct(
        private string $recordTypeId,
        private string $ownerId,
        private IntroducerAccountType $type,
        private string $name,
        private ?string $email,
        private ?string $phone,
        private ?AuState $billingState,
        private ?string $servicePlanName,
        private ?string $servicePlanCode,
        private ?string $enterpriseId,
        private string $groupId,
        private bool $usesCoPilotProcessing,
    ) {}

    public static function fromIntroducerGroupOwnerAndAccountRecord(Group $introducerGroup, string $ownerId, string $recordId): self
    {
        return new self(
            recordTypeId: $recordId,
            ownerId: $ownerId,
            type: $introducerGroup->usesMyCrm() ? IntroducerAccountType::MYCRM : IntroducerAccountType::AFX,
            name: $introducerGroup->name,
            email: $introducerGroup->referralAgreementExecutors()->first()?->email,
            phone: $introducerGroup->referralAgreementExecutors()->first()?->phone,
            billingState: $introducerGroup->state,
            servicePlanName: $introducerGroup->service_plan_name,
            servicePlanCode: $introducerGroup->service_plan_code,
            enterpriseId: $introducerGroup->enterprise_id,
            groupId: $introducerGroup->id,
            usesCoPilotProcessing: $introducerGroup->settings->usesCoPilotProcessing,
        );
    }

    public function toArray(): array
    {
        return [
            'RecordTypeId' => $this->recordTypeId,
            'EntityType__c' => 'Company',
            'AgreementType__c' => 'LMG',
            'Type' => $this->type->value,
            'OwnerId' => $this->ownerId,
            'Name' => $this->name,
            'Email__c' => $this->email,
            'Phone' => $this->phone,
            'BusinessName__c' => $this->name,
            'BillingState' => $this->billingState?->value,
            'NodifiID__c' => $this->groupId,
            'IsIntroducer__c' => true,
            'LMG_ServicePlanName__c' => $this->servicePlanName,
            'LMG_ServicePlanCode__c' => $this->servicePlanCode,
            'LMG_EnterpriseId__c' => $this->enterpriseId,
            'CoPilot_Processing__c' => $this->usesCoPilotProcessing,
        ];
    }
}
