<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Actions\Concerns\MocksAction;
use App\User;
use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Support\Facades\Password;

class SendPasswordReset
{
    use MocksAction;

    public function __invoke(User $user): void
    {
        /** @var PasswordBroker $broker */
        $broker = Password::broker(config('fortify.passwords'));

        $user->sendPasswordResetNotification(
            $broker->createToken($user)
        );

        event(new PasswordResetLinkSent($user));
    }
}
