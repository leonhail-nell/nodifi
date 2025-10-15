<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\UserData;
use App\Salesforce\Enums\SalesforceObject;

class FindUserByNodifiIdAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::User;

    public function __invoke(string $id): UserData
    {
        $response = $this->executeQueryRaw(
            $this->buildQuery($id, $this->defaultFields())
        );

        return UserData::fromArray($this->getFirstRecord($response));
    }

    protected function buildQuery(string $id, array $fields): string
    {
        return sprintf(
            "SELECT %s FROM User WHERE NodifiUserId__c = '%s' AND IsActive = true",
            implode(', ', $fields),
            addslashes($id)
        );
    }

    protected function defaultFields(): array
    {
        return [
            'Id',
            'Email',
            'FirstName',
            'LastName',
            'IsActive',
        ];
    }
}
