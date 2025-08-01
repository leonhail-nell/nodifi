<?php

declare(strict_types=1);

namespace App\ClientPortal\Actions;

use App\ClientPortal\Notifications\ClientPortalWelcomeNotification;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProvisionClientPortalUser
{
    public function __invoke(Person $person, Group $group, User $brokerUser, Application $application): User
    {
        throw_unless(
            filled($person->email),
            ValidationException::withMessages([
                'personId' => 'The selected person does not have an email address.',
            ])
        );

        $user = $this->findOrCreateUser($person, $group, $brokerUser);

        throw_if(
            $user->platform !== Platform::CustomerPortal->value,
            new RuntimeException('Only an existing client portal user can be provisioned.')
        );

        $this->sendWelcomeNotification($user, $brokerUser, $person);

        $application->users()->syncWithPivotValues(
            [$user->id],
            ['people_id' => $person->id],
            false
        );

        return $user;
    }

    private function findOrCreateUser(Person $person, Group $group, User $brokerUser): User
    {
        /** @var \App\User|null $user */
        $user = Auth::createUserProvider('users')?->retrieveByCredentials([
            'email' => $person->email,
        ]);

        if (is_null($user)) {
            $user = User::forceCreate([
                'email' => $person->email,
                'default_group_id' => $group->id,
                'platform' => Platform::CustomerPortal->value,
                'active' => 1,
            ]);

            $user->userSetting()->create([
                'bid' => 0,
                'b2b' => 0,
            ]);

            $user->creator()->associate($brokerUser)->save();

            $user->groups()->syncWithoutDetaching([
                $group->id,
            ]);
        }

        return $user;
    }

    private function sendWelcomeNotification(User $user, User $brokerUser, Person $person): void
    {
        /** @var \Illuminate\Auth\Passwords\PasswordBroker $broker */
        $broker = Password::broker(config('fortify.passwords'));

        abort_if(
            $broker->getRepository()->recentlyCreatedToken($user),
            Response::HTTP_TOO_MANY_REQUESTS
        );

        $token = $broker->createToken($user);

        $person->notify(new ClientPortalWelcomeNotification(
            broker: $brokerUser,
            client: $person,
            token: $token,
        ));
    }
}
