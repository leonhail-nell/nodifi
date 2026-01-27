<?php

declare(strict_types=1);

namespace App\ClientPortal\Data\Responses;

use App\ClientPortal\Notifications\ClientPortalWelcomeNotification;
use App\Data\Data;
use App\Models\Application\Person;
use App\PasswordReset;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ClientPortalPeopleData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public bool $clientPortalAccessSent,
        public bool $factFindEnabled,
        public string $accountSetupUrl,
        public bool $hasSetupAccount,
        public bool $isTokenExpired,
    ) {}

    public static function fromPerson(Person $person): self
    {
        $notification = $person->notifications()
            ->where('type', ClientPortalWelcomeNotification::class)
            ->first();

        $user = $person->application?->users()
            ->wherePivot('person_id', $person->id)
            ->first();

        $passwordReset = PasswordReset::where('email', $user?->email)->first();
        $tokenExpiryMinutes = (int) config('auth.passwords.' . config('fortify.passwords', 'users') . '.expire', 60);
        $isTokenExpired = $passwordReset?->created_at?->addMinutes($tokenExpiryMinutes)->isPast() ?? true;
        $hasSetupAccount = filled($user?->password);

        return new self(
            $person->id,
            $person->display_name ?? '',
            $person->email ?? '',
            filled($notification),
            filled($user),
            (! $hasSetupAccount && ! $isTokenExpired) ? ($notification?->data['url'] ?? '') : '',
            $hasSetupAccount,
            $isTokenExpired,
        );
    }
}
