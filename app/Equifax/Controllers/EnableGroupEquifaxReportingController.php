<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Data\FeatureStatusData;
use App\Enums\ApiGroup;
use App\Equifax\Requests\EnableGroupEquifaxReportingRequest;
use App\Events\EquifaxEnabled;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class EnableGroupEquifaxReportingController extends Controller
{
    #[Operation('Enable Group Equifax Reporting')]
    #[Tag(ApiGroup::Equifax->value)]
    #[Response(FeatureStatusData::class)]
    #[Request(EnableGroupEquifaxReportingRequest::class)]
    public function __invoke(EnableGroupEquifaxReportingRequest $request)
    {
        $request->user()->defaultGroup->settings->canUseEquifax = true;
        $request->user()->defaultGroup->save();

        EquifaxEnabled::dispatch($request->user(), $request->user()->defaultGroup);

        return new FeatureStatusData(enabled: true);
    }
}
