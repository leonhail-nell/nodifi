<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Data\FeatureStatusData;
use App\Equifax\Requests\EnableGroupEquifaxReportingRequest;
use App\Events\EquifaxEnabled;
use App\Http\Controllers\Controller;

class EnableGroupEquifaxReportingController extends Controller
{
    public function __invoke(EnableGroupEquifaxReportingRequest $request)
    {
        $request->user()->defaultGroup->settings->canUseEquifax = true;
        $request->user()->defaultGroup->save();

        EquifaxEnabled::dispatch($request->user(), $request->user()->defaultGroup);

        return new FeatureStatusData(enabled: true);
    }
}
