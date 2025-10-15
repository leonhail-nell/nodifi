<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\RecordTypeData;
use App\Salesforce\Enums\SalesforceObject;
use Illuminate\Support\Collection;

class GetRecordTypesAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::RecordType;

    /**
     * @param  string[]  $objectTypes
     * @return Collection<int, RecordTypeData>
     */
    public function __invoke(array $objectTypes): Collection
    {
        $response = $this->executeQueryRaw(
            $this->buildQuery($objectTypes, $this->defaultFields())
        );

        return collect($response['records'])->map(fn (array $record) => RecordTypeData::fromArray($record));
    }

    protected function buildQuery(array $objectTypes, array $fields): string
    {
        $objectTypesCondition = collect($objectTypes)
            ->map(fn (string $type) => "'{$type}'")
            ->implode(', ');

        return sprintf(
            'SELECT %s FROM RecordType WHERE SobjectType IN (%s)',
            implode(', ', $fields),
            $objectTypesCondition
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
