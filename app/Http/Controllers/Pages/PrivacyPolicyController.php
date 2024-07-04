<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Inertia\Inertia;

class PrivacyPolicyController
{
    public function __invoke()
    {
        return Inertia::render('Afx/PrivacyPolicyPage');
    }
}
