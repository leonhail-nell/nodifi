<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\DirectIntegrations\Actions\ResolveSupportedDirectIntegrations;
use App\Enablement\DirectIntegrations\Data\Responses\SupportedDirectIntegrationsData;
use App\Models\Application\Application;

class GetSupportedDirectIntegrationsController
{
    public function __invoke(
        Application $application,
        ResolveSupportedDirectIntegrations $resolveSupportedDirectIntegrations,
    ) {
        return SupportedDirectIntegrationsData::fromApplicationAndIntegrations(
            $application,
            $resolveSupportedDirectIntegrations->__invoke(),
        );
    }
}
