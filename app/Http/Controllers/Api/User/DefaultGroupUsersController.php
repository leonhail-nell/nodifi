<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Data\UserData;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\User;
use Illuminate\Http\Request;

class DefaultGroupUsersController extends Controller
{
    #[Operation('List of Users in Default Group')]
    #[Tag(ApiGroup::AccountSettings->value)]
    #[Response(UserData::class)]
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
