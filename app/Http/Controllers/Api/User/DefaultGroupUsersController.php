<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Data\UserData;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Request;

class DefaultGroupUsersController extends Controller
{
    #[Operation('List of Users in Default Group')]
    #[Tag('Users')]
    #[Response(UserData::class)]
    public function __invoke(Request $request)
    {
        return UserData::collection($request->user()->defaultGroup?->users);
    }
}
