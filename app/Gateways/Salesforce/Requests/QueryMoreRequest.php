<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Requests;

use myoutdeskllc\SalesforcePhp\SalesforceApi;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Fetches the next page of a paginated Salesforce SOQL query.
 *
 * Salesforce returns a `nextRecordsUrl` in the format:
 *   /services/data/v51.0/query/01g...
 *
 * The SalesforceApiConnector base URL is:
 *   {instanceUrl}/services/data/{version}
 *
 * So we strip the versioned prefix to get the endpoint relative to the
 * connector base URL (e.g. `/query/01g...`).
 */
final class QueryMoreRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(private readonly string $nextRecordsUrl) {}

    public function resolveEndpoint(): string
    {
        $prefix = '/services/data/'.SalesforceApi::getApiVersion();

        if (str_starts_with($this->nextRecordsUrl, $prefix)) {
            return substr($this->nextRecordsUrl, strlen($prefix));
        }

        return $this->nextRecordsUrl;
    }
}
