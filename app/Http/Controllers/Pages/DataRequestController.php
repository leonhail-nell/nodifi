<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Inertia\Inertia;

class DataRequestController
{
    public function __invoke()
    {
        return Inertia::render(isAfx() ? 'Afx/DataRequestPage' : 'DataRequestPage', []);
    }
}
