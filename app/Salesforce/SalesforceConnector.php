<?php

declare(strict_types=1);

namespace App\Salesforce;

use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;

/**
 * Data-API connector used for every Salesforce request after login.
 *
 * `$allowBaseUrlOverride = true` is retained as defence-in-depth: if any
 * request class under this connector ever resolves to an absolute URL, Saloon
 * will permit it rather than throwing. All endpoints used with this connector
 * are defined in server-side code, not user input, so the override is safe
 * per CVE-2026-33182.
 */
class SalesforceConnector extends SalesforceApiConnector
{
    public bool $allowBaseUrlOverride = true;
}
