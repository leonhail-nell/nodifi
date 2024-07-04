<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Inertia\Inertia;

class SecurityIncidentReportController
{
    public function __invoke()
    {
        return Inertia::render(isAfx() ? 'Afx/SecurityIncidentReportPage' : 'SecurityIncidentReportPage', []);
    }
}
