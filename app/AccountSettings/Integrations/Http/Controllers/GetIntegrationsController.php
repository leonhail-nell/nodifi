<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Http\Controllers;

use App\AccountSettings\Integrations\Data\Responses\IntegrationIndexData;
use App\Enablement\DirectIntegrations\Actions\ResolveSupportedDirectIntegrations;
use App\Models\Application\ConnectorType;
use Illuminate\Http\Request;

class GetIntegrationsController
{
    public function __invoke(
        Request $request,
        ResolveSupportedDirectIntegrations $resolve,
    ) {
        $supported = collect($resolve->__invoke());

        return ConnectorType::active()
            ->orderBy('name')
            ->get()
            ->filter(
                fn ($connectorType) => is_null($connectorType->lender?->slug) || $supported->contains(
                    fn ($integration) => $integration->lender->value === $connectorType->lender->slug
                        && $connectorType->lenderFeatures()->contains($integration->feature)
                )
            )
            ->values()
            ->map(fn (ConnectorType $connectorType) => IntegrationIndexData::fromConnectorType(
                user: $request->user(),
                connectorType: $connectorType
            ));
    }
}
