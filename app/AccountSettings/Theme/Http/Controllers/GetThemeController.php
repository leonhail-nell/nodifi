<?php

declare(strict_types=1);

namespace App\AccountSettings\Theme\Http\Controllers;

use App\AccountSettings\Theme\Data\Responses\ThemeData;
use Illuminate\Http\Request;

class GetThemeController
{
    public function __invoke(
        Request $request,
    ) {
        return ThemeData::fromUser($request->user());
    }
}
