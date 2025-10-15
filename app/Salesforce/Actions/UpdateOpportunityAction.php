<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\OpportunityData;
use App\Salesforce\Enums\SalesforceObject;
use myoutdeskllc\SalesforcePhp\Constants\StandardObjects;

class UpdateOpportunityAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Opportunity;

    public function __invoke(string $id, array $attributes): OpportunityData
    {
        $this->salesforce->updateRecord(StandardObjects::OPPORTUNITY, $id, $attributes);

        // Fetch the updated record to return complete data
        $result = $this->salesforce->getStandardObjectApi()->getOpportunity($id, [
            'Id',
            'Name',
            'StageName',
            'Amount',
            'CloseDate',
            'Owner.NodifiUserId__c',
        ]);

        return OpportunityData::fromArray($result);
    }
}
