<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Data\Applications\LenderData;
use App\Data\Groups\GroupData;
use App\Models\Application\Lender;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class GroupPageController
{
    public function __invoke()
    {
        return Inertia::render('Settings/GroupSettingsPage', [
            'lenders' => LenderData::collection(Lender::where('features', '!=', 0)->get()),
            'groups' => GroupData::collection(Auth::user()->groups),
        ]);
    }
}
