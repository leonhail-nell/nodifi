<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use Illuminate\Http\Request;
use Inertia\Inertia;

class UserPageController
{
    public function __invoke(Request $request)
    {
        return Inertia::render(isAfx() ? 'Afx/Settings/UserSettingsPage' : 'Settings/UserSettingsPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'status2FA' => (bool) $request->user()->two_factor_confirmed,
        ]);
    }
}
