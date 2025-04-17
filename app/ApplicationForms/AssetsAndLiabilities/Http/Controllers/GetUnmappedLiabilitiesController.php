<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\LiabilityFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\GetUnmappedLiabilityRequest;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObjectMapping;

final readonly class GetUnmappedLiabilitiesController
{
    public function __invoke(
        GetUnmappedLiabilityRequest $request,
        Application $application,
    ) {
        $asset = Asset::make([
            'kind_id' => $request->input('assetKind'),
        ]);

        return $application->liabilities
            ->filter(fn (Liability $liability): bool => $liability->assets->isEmpty() && FinancialObjectMapping::from($liability)->and($asset)->isValid())
            ->map(LiabilityFormData::fromLiability(...))
            ->values();
    }
}
