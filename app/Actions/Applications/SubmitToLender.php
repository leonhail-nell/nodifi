<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Services\LenderSubmitService;
use Illuminate\Http\Request;

class SubmitToLender
{
    use Makeable;

    public function __invoke(Request $request, Application $application): Application
    {
        LenderSubmitService::$routeName = 'lender-submit';
        LenderSubmitService::$request = $request;
        (new LenderSubmitService([
            'data' => [
                'application' => $application->guid,
            ],
        ], false))->run();

        return $application->fresh();
    }
}
