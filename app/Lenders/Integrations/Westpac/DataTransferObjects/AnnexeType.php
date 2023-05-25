<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class AnnexeType extends DataTransferObject
{
    public string $UniqueID;

    public ?ChecklistType $checklist;

    public ?FastTrackPoliciesType $fastTrackPolicies;

    public ?IPFSettlementCheckListType $IPFSettlementCheckList;

    public ?SupportingDocumentsType $supportingDocuments;

    public ?SettingType $setting;

    public ?EligibilityType $eligibility;

    public ?SalesManagerType $salesManager;

    public ?VendorProgramType $vendorProgram;

    public ?WhiteLabelLenderType $whiteLabelLender;

    public ?BrokerDetailsType $brokerDetails;

    public ?BrokerageDetailsType $brokerageDetails;

    public ?BankerDetailsType $bankerDetails;

    public ?string $businessUnit;

    public ?string $brokerGroupName;

    public ?string $brokerGroupCompanyName;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
