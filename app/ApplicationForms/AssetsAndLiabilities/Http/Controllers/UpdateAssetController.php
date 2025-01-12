<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveAsset;
use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveAssetWithLiability;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\AssetFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveAssetRequest;
use App\Models\Application\Application;
use App\Models\Application\Asset;

class UpdateAssetController
{
    public function __invoke(
        SaveAssetRequest $request,
        Application $application,
        Asset $asset,
        SaveAsset $saveAsset,
        SaveAssetWithLiability $saveAssetWithLiability,
    ) {
        return AssetFormData::fromAsset($request->saveAsset(
            saveAsset: $saveAsset,
            saveAssetWithLiability: $saveAssetWithLiability
        ));
    }
}
