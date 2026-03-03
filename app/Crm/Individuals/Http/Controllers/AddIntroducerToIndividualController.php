<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Http\Requests\AddIntroducerToIndividualRequest;
use App\Crm\Individuals\Data\Responses\IndividualIntroducerData;
use App\Enums\Platform;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AddIntroducerToIndividualController
{
    public function __invoke(
        AddIntroducerToIndividualRequest $request,
        Individual $individual,
    ) {
        $introducerGroup = Organisation::findOrFail($request->string('organisationId'))
            ->introducerGroup ?: throw new RuntimeException('Missing introducer group.');

        throw_if(
            condition: $introducerGroup
                ->introducerUsers
                ->flatMap->individuals
                ->contains->hasKey($individual->id),
            exception: ValidationException::withMessages([
                'individual' => 'This individual is already an introducer for this organisation.',
            ]),
        );

        throw_if(
            condition: $introducerGroup->platform !== Platform::IntroducerPortal,
            exception: ValidationException::withMessages([
                'organisationId' => 'This organisation is not an introducer.',
            ]),
        );

        $user = User::forceCreate([
            'default_group_id' => $introducerGroup->id,
            'platform' => Platform::IntroducerPortal,
            // We set the user to inactive with no password, as this
            // user will not yet be provisioned.
            'active' => false,
            'password' => null,
            'first_name' => $individual->first_name,
            'last_name' => $individual->last_name,
            'email' => $individual->email ?: '',
            'phone' => $individual->phone?->value(),
        ])->refresh();

        $user->groups()->attach($introducerGroup);

        $individual->introducerUsers()->attach($user);

        $user->userSetting()->create([
            'b2b' => 1,
            'introducer_email' => $individual->email,
            'introducer_phone' => $individual->phone?->value(),
            'introducer' => 1,
        ]);

        return IndividualIntroducerData::fromUser($user, $individual->owningBrokerGroup);
    }
}
