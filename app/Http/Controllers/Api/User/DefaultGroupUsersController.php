<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Data\UserData;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;

class DefaultGroupUsersController extends Controller
{
    public function __invoke(Request $request)
    {
        return UserData::collection(
            User::active()
                ->whereNotNull('default_group_id')
                ->where('default_group_id', $request->user()->default_group_id)
                ->get()
        );
    }
}
