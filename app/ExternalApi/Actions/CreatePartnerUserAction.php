<?php

declare(strict_types=1);

namespace App\ExternalApi\Actions;

use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\User;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

final class CreatePartnerUserAction
{
    public function __invoke(
        Group $partner,
        string $externalId,
        string $firstName,
        string $lastName,
        string $email,
        ?string $mobile,
    ): User {
        $this->ensureValidContext($partner, $externalId);

        $user = $partner->users()->forceCreate([
            'default_group_id' => $partner->id,
            'platform' => Platform::IntroducerPortal,
            'active' => true,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $mobile,
            ...(match ($partner->crm) {
                Crm::MyCRM => ['mycrm_id' => $externalId],
                Crm::NodifiCRM => ['nodificrm_id' => $externalId],
                default => [],
            }),
        ])->refresh()->load('defaultGroup.destinationGroup');

        $user->userSetting()->create([
            'b2b' => 1,
        ]);

        $this->sendPasswordResetNotification($user);

        return $user;
    }

    protected function sendPasswordResetNotification(User $user): void
    {
        /** @var \Illuminate\Auth\Passwords\PasswordBroker $broker */
        $broker = Password::broker(config('fortify.passwords'));

        $user->sendPasswordResetNotification(
            $broker->createToken($user)
        );

        event(new PasswordResetLinkSent($user));
    }

    protected function ensureValidContext(Group $partner, string $externalId): void
    {
        Validator::make(
            ['externalId' => $externalId],
            [
                'externalId' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique(User::class, match ($partner->destinationGroup?->crm) {
                        Crm::MyCRM => 'mycrm_id',
                        default => 'nodificrm_id',
                    })->where(fn (Builder $query) => $query->where([
                        'default_group_id' => $partner->id,
                        'platform' => Platform::IntroducerPortal->value,
                    ])),
                ],
            ],
            [
                'externalId.unique' => 'This user already exists for this partner.',
            ]
        )->validate();
    }
}
