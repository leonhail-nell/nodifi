<?php

declare(strict_types=1);

namespace App\ClientPortal\Actions;

use App\ClientPortal\Notifications\ClientPortalWelcomeNotification;
use App\Enums\Platform;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\User;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProvisionClientPortalUser
{
    public function __invoke(Person $person, User $brokerUser, Application $application, bool $factFindEnabled): User
    {
        throw_unless(
            filled($person->email),
            ValidationException::withMessages([
                'personId' => 'The selected person does not have an email address.',
            ])
        );

        $user = $this->findOrCreateUser($person, $brokerUser);

        throw_if(
            $user->platform !== Platform::CustomerPortal->value,
            new RuntimeException('Only an existing client portal user can be provisioned.')
        );

        $this->sendWelcomeNotification($user, $brokerUser, $person);

        $application->users()->syncWithPivotValues(
            $user,
            [
                'person_id' => $person->id,
                'fact_find_enabled' => $factFindEnabled,
            ],
            false
        );

        return $user;
    }

    private function findOrCreateUser(Person $person, User $brokerUser): User
    {
        throw_if(
            is_null($brokerUser->defaultGroup),
            new RuntimeException('User does not have a default group.'),
        );

        $user = User::query()
            ->whereEmail($person->email)
            ->wherePlatform(Platform::CustomerPortal->value)
            ->whereDefaultGroupId($brokerUser->defaultGroup->id)
            ->first() ?? null;

        if (is_null($user)) {
            $user = User::forceCreate([
                'email' => $person->email,
                'default_group_id' => $brokerUser->defaultGroup->id,
                'platform' => Platform::CustomerPortal->value,
                'active' => 1,
            ]);

            $user->userSetting()->create([
                'bid' => 0,
                'b2b' => 0,
            ]);

            $user->creator()->associate($brokerUser)->save();

            $user->groups()->syncWithoutDetaching([
                $brokerUser->defaultGroup->id,
            ]);
        }

        return $user;
    }

    private function sendWelcomeNotification(User $user, User $brokerUser, Person $person): void
    {
        /** @var PasswordBroker $broker */
        $broker = Password::broker(config('fortify.passwords'));

        $token = $broker->createToken($user);

        $person->notify(new ClientPortalWelcomeNotification(
            broker: $brokerUser,
            client: $person,
            token: $token,
            isReturningUser: ! $user->wasRecentlyCreated && filled($user->password),
        ));
    }
}
