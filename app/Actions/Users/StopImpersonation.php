<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\User;
use App\Values\ImpersonationToken;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

final readonly class StopImpersonation
{
    public function __invoke(Request $request): void
    {
        $token = ImpersonationToken::resolve($request);

        if (! $token instanceof ImpersonationToken) {
            throw ValidationException::withMessages([
                'impersonation' => 'No active impersonation session.',
            ]);
        }

        /** @var User|null $impersonator */
        $impersonator = User::query()->find($token->impersonatorId);

        /** @var User|null $impersonatedUser */
        $impersonatedUser = User::query()->find($token->impersonatedUserId);

        ImpersonationToken::clear($request);

        if ($impersonator && $impersonatedUser) {
            activity('impersonation')
                ->causedBy($impersonator)
                ->performedOn($impersonatedUser)
                ->withProperties([
                    'impersonator_id' => $impersonator->id,
                    'impersonated_user_id' => $impersonatedUser->id,
                ])
                ->log('Stopped impersonating '.$impersonatedUser->name);
        }
    }
}
