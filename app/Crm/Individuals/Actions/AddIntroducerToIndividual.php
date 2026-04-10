<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Crm\Individuals\Exceptions\IntroducerException;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;

final readonly class AddIntroducerToIndividual
{
    public function __invoke(Individual $individual, Group $introducerGroup): User
    {
        $introducerGroup->loadMissing('introducerUsers');

        throw_if(
            condition: $introducerGroup->platform !== Platform::IntroducerPortal,
            exception: IntroducerException::invalidGroupPlatform(),
        );

        throw_if(
            condition: $introducerGroup
                ->introducerUsers
                ->flatMap->individuals
                ->contains->hasKey($individual->id),
            exception: IntroducerException::alreadyIntroducer(),
        );

        $user = User::forceCreate([
            'default_group_id' => $introducerGroup->id,
            'platform' => Platform::IntroducerPortal,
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

        return $user;
    }
}
