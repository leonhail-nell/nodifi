<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;

final readonly class IndexPageController
{
    public function __invoke(
        Request $request,
    ) {
        $canCreateReferral = $request->user()?->canCreateDirectReferral() ?: false;

        return redirect(match (true) {
            isAfx() && $canCreateReferral => '/create-referral',
            isAfx() => '/marketplace',
            default => '/home',
        });
    }
}
