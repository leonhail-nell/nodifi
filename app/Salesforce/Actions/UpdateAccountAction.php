<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\AccountData;
use App\Salesforce\Enums\SalesforceObject;
use myoutdeskllc\SalesforcePhp\Constants\StandardObjects;

class UpdateAccountAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Account;

    public function __invoke(string $id, array $attributes): AccountData
    {
        $this->salesforce->updateRecord(StandardObjects::ACCOUNT, $id, $attributes);

        // Fetch the updated record to return complete data
        $result = $this->salesforce->getStandardObjectApi()->getAccount($id, [
            'Id',
            'Name',
            'Owner.NodifiUserId__c',
            'MyCRM_ID__c',
            'Email__c',
            'EntityType__c',
            'Phone',
            'AccountName__c',
            'BusinessName__c',
            'BusinessAddress__c',
        ]);

        return AccountData::fromArray($result);
    }
}
