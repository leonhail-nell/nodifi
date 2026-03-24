<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Http\Requests\UpdateIndividualIntroducerRequest;
use App\Models\Crm\Individual;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

final readonly class UpdateIndividualIntroducerController
{
    public function __invoke(
        Individual $individual,
        User $introducerUser,
        UpdateIndividualIntroducerRequest $request,
    ) {
        Gate::denyIf(
            condition: $introducerUser->defaultGroupOrFail()->usesAfx(),
            message: 'Cannot modify Asset Finance Exchange introducers.'
        );

        throw_if(
            condition: $request->filled('email') && User::query()
                ->where('email', $request->input('email'))
                ->where('id', '!=', $introducerUser->id)
                ->whereHas('defaultGroup', fn ($q) => $q->where(
                    'destination_group_id',
                    $introducerUser->defaultGroupOrFail()->destination_group_id,
                ))
                ->exists(),
            exception: ValidationException::withMessages([
                'email' => 'Unable to create user as another already exists with the same email address.',
            ]),
        );

        // Disable the user's login if they are not an introducer or
        // support person.
        if (! $request->boolean('introducer') && ! $request->boolean('introducerSupport')) {
            $introducerUser->update([
                'active' => false,
            ]);
        }

        $introducerUser->userSetting()->firstOrFail()->update([
            'introducer' => $request->boolean('introducer'),
            'introducer_support' => $request->boolean('introducerSupport'),
            'introducer_email' => $request->input('email'),
            'introducer_phone' => $request->filled('phone') ? new AustralianPhoneNumber($request->input('phone'))->value() : null,
        ]);

        return response()->noContent();
    }
}
