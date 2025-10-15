<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\ContactData;
use App\Salesforce\Enums\SalesforceObject;
use myoutdeskllc\SalesforcePhp\Constants\StandardObjects;

class CreateContactAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Contact;

    public function __invoke(array $attributes): ContactData
    {
        $result = $this->salesforce->createRecord(StandardObjects::CONTACT, $attributes);

        return ContactData::fromArray([
            'Id' => $result['id'],
            ...$attributes,
        ]);
    }
}
