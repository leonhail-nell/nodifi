<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Enums\Platform;
use App\Nodifi\Enum\RoleName;
use App\User;
use App\Values\ImpersonationToken;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

final readonly class StartImpersonation
{
    public function __invoke(Request $request, User $impersonator, User $targetUser): void
    {
        if (! $impersonator->userSetting?->can_impersonate_users) {
            throw ValidationException::withMessages([
                'impersonation' => 'You are not authorised to impersonate users.',
            ]);
        }

        if (Platform::tryFrom($impersonator->platform ?: '') !== Platform::Nodifi) {
            throw ValidationException::withMessages([
                'impersonation' => 'Impersonation is only available on the Nodifi platform.',
            ]);
        }

        if (! $targetUser->active) {
            throw ValidationException::withMessages([
                'user' => 'The target user is not active.',
            ]);
        }

        if (! $targetUser->userSetting?->b2b) {
            throw ValidationException::withMessages([
                'user' => 'The target user is not a B2B user.',
            ]);
        }

        if ($targetUser->hasRole(RoleName::Admin)) {
            throw ValidationException::withMessages([
                'user' => 'Admin users cannot be impersonated.',
            ]);
        }

        if ($impersonator->id === $targetUser->id) {
            throw ValidationException::withMessages([
                'user' => 'You cannot impersonate yourself.',
            ]);
        }

        ImpersonationToken::store($request, (int) $impersonator->id, (int) $targetUser->id);

        activity('impersonation')
            ->causedBy($impersonator)
            ->performedOn($targetUser)
            ->withProperties([
                'impersonator_id' => $impersonator->id,
                'impersonated_user_id' => $targetUser->id,
            ])
            ->log('Started impersonating '.$targetUser->name);
    }
}
