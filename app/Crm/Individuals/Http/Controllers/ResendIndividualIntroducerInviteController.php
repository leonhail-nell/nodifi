<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Actions\Users\SendPasswordReset;
use App\Models\Crm\Individual;
use App\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

final readonly class ResendIndividualIntroducerInviteController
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

        throw_unless(
            condition: $introducerUser->active,
            exception: ValidationException::withMessages([
                'introducerUser' => 'Introducer account is not active.',
            ]),
        );

        $sendPasswordReset->__invoke($introducerUser);

        return response()->noContent();
    }
}
