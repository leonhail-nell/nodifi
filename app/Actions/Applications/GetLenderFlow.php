<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\Nodifi\Services\LenderFlowService;
use Illuminate\Http\Request;

class GetLenderFlow
{
    public function __invoke(Request $request, Application $application): string
    {
        LenderFlowService::$routeName = 'lender-flow';
        LenderFlowService::$request = $request;
        $lenderFlowService = new LenderFlowService([
            'application' => $application->guid,
        ], false);

        $lenderFlowService->run();

        return $lenderFlowService->responseData['flow'] ?? '';
    }
}
