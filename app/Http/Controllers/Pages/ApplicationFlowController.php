<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Models\Application\Application;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ApplicationFlowController
{
    public function __invoke(Application $application, Request $request)
    {
        return Inertia::render('ApplicationFlowPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
            'applicationType' => $application->applicationType(),
        ]);
    }
}
