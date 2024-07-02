<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Actions\Fortify\ConfirmTwoFactor;
use App\Actions\Fortify\DisableTwoFactor;
use App\Enums\NotificationType;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;

class TwoFactorPageController
{
    public function index(Request $request, EnableTwoFactorAuthentication $enableTwoFactorAuthentication)
    {
        if (! $request->user()->two_factor_secret) {
            $enableTwoFactorAuthentication($request->user());
        }

        return Inertia::render(isAfx() ? 'Afx/Settings/TwoFactorSettingsPage' : 'Settings/TwoFactorSettingsPage', [
            'qrCode' => $request->user()->twoFactorQrCodeSvg(),
            'recoveryCodes' => $request->user()->recoveryCodes(),
        ]);
    }

    public function store(Request $request, ConfirmTwoFactor $confirmTwoFactor)
    {
        $confirmTwoFactor($request->user(), $request->input('code'));

        return redirect(route('inertia.settings.user'))->withNotification(
            NotificationType::Success,
            'Two Factor Authentication Enabled',
            'Two Factor Authentication has been enabled for this account'
        );
    }

    public function delete(Request $request, DisableTwoFactor $disableTwoFactor)
    {
        $disableTwoFactor($request->user());

        return back()->withNotification(
            NotificationType::Success,
            'Two Factor Authentication Disabled',
            'Two Factor Authentication has been disabled for this account'
        );
    }
}
