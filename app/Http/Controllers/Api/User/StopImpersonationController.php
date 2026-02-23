<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\User;

use App\Actions\Users\StopImpersonation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class StopImpersonationController
{
    public function __invoke(Request $request, StopImpersonation $action): JsonResponse
    {
        $action->__invoke($request);

        return response()->json(['message' => 'Impersonation stopped.']);
    }
}
