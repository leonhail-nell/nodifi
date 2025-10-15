<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Enums\SalesforceObject;
use App\Salesforce\Exceptions\UnexpectedRecordsException;
use InvalidArgumentException;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use RuntimeException;

abstract class SalesforceAction
{
    protected SalesforceObject $object;

    public function __construct(protected SalesforceApi $salesforce) {}

    protected function defaultFields(): array
    {
        return [
            'Id',
        ];
    }

    protected function ensureOneRecordExists(array $response): void
    {
        $this->ensureRecordCountMatches($response, 1);
    }

    protected function getFirstRecord(array $response): array
    {
        $this->ensureOneRecordExists($response);

        return $response['records'][0];
    }

    protected function ensureRecordCountMatches(array $response, int $expected): void
    {
        $found = $response['totalSize'] ?? 0;

        if ($found === $expected) {
            return;
        }

        match ($found) {
            0 => throw UnexpectedRecordsException::noneFound($this->object, $expected),
            1 => throw UnexpectedRecordsException::oneFound($this->object, $expected),
            default => throw UnexpectedRecordsException::multipleRecordsFound($this->object, $expected, $found)
        };
    }

    protected function executeQueryRaw(string $query): array
    {
        return $this->salesforce->executeQueryRaw($query);
    }

    protected function getObject(string $id, array $fields): array
    {
        throw_unless(
            isset($this->object),
            new RuntimeException('You must specify the Salesforce object before calling `getObject`.'),
        );

        $method = match ($this->object) {
            SalesforceObject::Account => 'getAccount',
            SalesforceObject::Contact => 'getContact',
            SalesforceObject::Lead => 'getLead',
            SalesforceObject::Opportunity => 'getOpportunity',
            default => throw new InvalidArgumentException("Unhandled object type `{$this->object->value}`."),
        };

        return $this->salesforce->getStandardObjectApi()->{$method}(
            $id,
            array_unique($fields ?: $this->defaultFields())
        );
    }
}
