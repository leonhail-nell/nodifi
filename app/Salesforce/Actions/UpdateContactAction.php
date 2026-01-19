<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\ContactData;
use App\Salesforce\Enums\SalesforceObject;
use myoutdeskllc\SalesforcePhp\Constants\StandardObjects;

class UpdateContactAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Contact;

    public function __invoke(string $id, array $attributes): ContactData
    {
        $this->salesforce->updateRecord(StandardObjects::CONTACT, $id, $attributes);

        // Fetch the updated record to return complete data
        $result = $this->executeQueryRaw(
            sprintf(
                "SELECT Id, Owner.NodifiUserId__c, Owner.BrokerGroupId__c, MyCRMID__c, Email, Phone, MobilePhone, FirstName, MiddleName, LastName, Birthdate, Title, HasOptedOutOfEmail, (SELECT Campaign.Name from Contact.CampaignMembers) FROM Contact WHERE Id = '%s'",
                addslashes($id)
            )
        );

        return ContactData::fromArray($this->getFirstRecord($result));
    }
}
