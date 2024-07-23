<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;

class IndexPageController
{
    public function __invoke(
        Request $request,
    ) {
        return redirect(isAfx() ? '/create-referral' : '/home');
    }
}
