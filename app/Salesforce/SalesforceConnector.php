<?php

declare(strict_types=1);

namespace App\Salesforce;

use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;

/**
 * Extends the vendor connector to opt in to base URL override.
 *
 * LoginApiUser::resolveEndpoint() returns a fully qualified URL pointing to a
 * different path than the connector's base URL (oauth2/token vs services/data/).
 * Saloon v4 blocks this by default (CVE-2026-33182). Both URLs are derived from
 * server-side config, not user input, so the override is safe to enable here.
 */
class SalesforceConnector extends SalesforceApiConnector
{
    public bool $allowBaseUrlOverride = true;
}
