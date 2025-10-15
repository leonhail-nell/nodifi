<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\AccountData;
use App\Salesforce\Enums\SalesforceObject;

class FindAccountAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Account;

    public function __invoke(string $nodifiId, string $ownerId): AccountData
    {
        $response = $this->executeQueryRaw(
            $this->buildQuery($nodifiId, $ownerId, $this->defaultFields())
        );

        return AccountData::fromArray($this->getFirstRecord($response));
    }

    protected function buildQuery(string $nodifiId, string $ownerId, array $fields): string
    {
        return sprintf(
            "SELECT %s FROM Account WHERE NodifiID__c = '%s' AND OwnerId = '%s'",
            implode(', ', $fields),
            addslashes($nodifiId),
            addslashes($ownerId)
        );
    }

    protected function defaultFields(): array
    {
        return [
            'Id',
            'Owner.NodifiUserId__c',
            'MyCRM_ID__c',
            'Email__c',
            'EntityType__c',
            'Phone',
            'AccountName__c',
            'BusinessName__c',
            'BusinessAddress__c',
        ];
    }
}
