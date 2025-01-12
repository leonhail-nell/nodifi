<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Data\FeatureStatusData;
use App\Equifax\Requests\CheckEquifaxStatusRequest;
use App\Http\Controllers\Controller;

class CheckGroupEquifaxStatusController extends Controller
{
    public function __invoke(CheckEquifaxStatusRequest $request)
    {
        return new FeatureStatusData(
            enabled: $request->user()->defaultGroup->settings->canUseEquifax
        );
    }
}
