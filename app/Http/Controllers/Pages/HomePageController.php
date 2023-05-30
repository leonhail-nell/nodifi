<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Dashboard\GetDashboard;
use App\Http\Requests\Pages\HomePageRequest;
use Inertia\Inertia;

class HomePageController
{
    public function __invoke(
        HomePageRequest $request,
        GetDashboard $getDashboard,
    ) {
        $data = $getDashboard($request);

        return Inertia::render('HomePage', [
            'dashboard' => $data,
        ]);
    }
}
