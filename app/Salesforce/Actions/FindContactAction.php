<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\ContactData;
use App\Salesforce\Enums\SalesforceObject;

class FindContactAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Contact;

    public function __invoke(string $nodifiId, string $ownerId): ContactData
    {
        $response = $this->executeQueryRaw(
            $this->buildQuery($nodifiId, $ownerId, $this->defaultFields())
        );

        return ContactData::fromArray($this->getFirstRecord($response));
    }

    protected function buildQuery(string $nodifiId, string $ownerId, array $fields): string
    {
        return sprintf(
            "SELECT %s, (SELECT Campaign.Name from Contact.CampaignMembers) FROM Contact WHERE NodifiID__c = '%s' AND OwnerId = '%s'",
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
            'Owner.BrokerGroupId__c',
            'MyCRMID__c',
            'Email',
            'Phone',
            'MobilePhone',
            'FirstName',
            'MiddleName',
            'LastName',
            'Birthdate',
            'Title',
            'HasOptedOutOfEmail',
        ];
    }
}
