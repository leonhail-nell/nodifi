<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Data\UserData;
use Illuminate\Http\Request;

class CurrentUser
{
    public function __invoke(Request $request)
    {
        return UserData::from($request->user());
    }
}
