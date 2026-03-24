<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Actions\Users\SendPasswordReset;
use App\Models\Crm\Individual;
use App\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

final readonly class CreateIndividualIntroducerAccountController
{
    public function __invoke(
        Individual $individual,
        User $introducerUser,
        SendPasswordReset $sendPasswordReset,
    ) {
        Gate::denyIf(
            condition: $introducerUser->defaultGroupOrFail()->usesAfx(),
            message: 'Cannot modify Asset Finance Exchange introducers.'
        );

        Gate::denyIf(
            condition: filled($introducerUser->pivot->provisioned_at),
            message: 'Cannot modify users that have already been provisioned.'
        );

        throw_if(
            condition: blank($introducerUser->userSetting?->introducer_email),
            exception: ValidationException::withMessages([
                'introducerUser' => 'The introducer has no email address.',
            ]),
        );

        throw_if(
            condition: User::query()
                ->where('email', $introducerUser->userSetting->introducer_email)
                ->where('id', '!=', $introducerUser->id)
                ->whereHas('defaultGroup', fn ($q) => $q->where(
                    'destination_group_id',
                    $introducerUser->defaultGroupOrFail()->destination_group_id,
                ))
                ->exists(),
            exception: ValidationException::withMessages([
                'introducerUser' => 'Unable to create user as another already exists with the same email address.',
            ]),
        );

        // The introducer user is already created at this point, we simply
        // need to provision it by setting it to `active`, and send the
        // account creation email.
        $introducerUser->update([
            'active' => true,
            'email' => $introducerUser->userSetting->introducer_email,
        ]);
        $sendPasswordReset->__invoke($introducerUser);

        // Mark this individual/user as provisioned.
        $introducerUser->individuals()->updateExistingPivot($individual->id, [
            'provisioned_at' => now(),
        ]);

        return response()->noContent();
    }
}
