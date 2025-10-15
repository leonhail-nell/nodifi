<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\RecordTypeData;
use App\Salesforce\Enums\SalesforceObject;

class GetRecordTypeAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::RecordType;

    public function __invoke(string $objectType, string $developerName): ?RecordTypeData
    {
        $response = $this->executeQueryRaw(
            $this->buildQuery($objectType, $developerName, $this->defaultFields())
        );

        if ($response['totalSize'] === 0) {
            return null;
        }

        $this->ensureOneRecordExists($response);

        return RecordTypeData::fromArray($response['records'][0]);
    }

    protected function buildQuery(string $objectType, string $developerName, array $fields): string
    {
        return sprintf(
            "SELECT %s FROM RecordType WHERE SobjectType = '%s' AND DeveloperName = '%s'",
            implode(', ', $fields),
            addslashes($objectType),
            addslashes($developerName)
        );
    }

    protected function defaultFields(): array
    {
        return [
            'Id',
            'Name',
            'DeveloperName',
            'SobjectType',
            'IsActive',
        ];
    }
}
