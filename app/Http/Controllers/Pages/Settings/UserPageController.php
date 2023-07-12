<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use Inertia\Inertia;

class UserPageController
{
    public function __invoke()
    {
        return Inertia::render('Settings/UserSettingsPage', []);
    }
}
