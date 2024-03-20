<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Data\FeatureStatusData;
use App\Equifax\Requests\CheckEquifaxStatusRequest;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CheckGroupEquifaxStatusController extends Controller
{
    #[Operation('Check Group Equifax Reporting Status')]
    #[Tag('Equifax Report')]
    #[Response(FeatureStatusData::class)]
    public function __invoke(CheckEquifaxStatusRequest $request)
    {
        return new FeatureStatusData(
            enabled: $request->user()->defaultGroup->settings->canUseEquifax
        );
    }
}
