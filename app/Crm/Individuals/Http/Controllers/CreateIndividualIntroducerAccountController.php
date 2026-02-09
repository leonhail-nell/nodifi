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

        throw_if(
            condition: blank($introducerUser->userSetting?->introducer_email),
            exception: ValidationException::withMessages([
                'introducerUser' => 'The introducer has no email address.',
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

        return response()->noContent();
    }
}
