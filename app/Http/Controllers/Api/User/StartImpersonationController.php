<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Actions\Users\StartImpersonation;
use App\User;
use App\Values\ImpersonationToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class StartImpersonationController
{
    public function __invoke(
        Request $request,
        User $user,
        StartImpersonation $action,
    ): JsonResponse {
        $token = ImpersonationToken::resolve($request);

        /** @var User $impersonator */
        $impersonator = filled($token)
            ? User::query()->findOrFail($token->impersonatorId)
            : $request->authenticatedUser();

        $action->__invoke($request, $impersonator, $user);

        return response()->json(['message' => 'Impersonation started.']);
    }
}
