<?php

declare(strict_types=1);

namespace App\Actions\Fortify\TwoFactorHandlers;

use App\Notifications\TwoFactorCodeNotification;
use App\User;
use Illuminate\Support\Facades\Context;
use RuntimeException;

class NotificationTwoFactorHandler implements TwoFactorHandler
{
    public function prepare(User $user): void
    {
        $platformDomain = Context::get('platform-domain');

        throw_if(
            is_null($platformDomain),
            new RuntimeException('Platform domain is not in context.'),
        );

        $code = (string) rand(100000, 999999);

        $user->update([
            'two_factor_notification_code' => $code,
            'two_factor_notification_code_expires_at' => now()->addMinutes(5),
        ]);

        $user->notify(new TwoFactorCodeNotification($code, $platformDomain));
    }

    public function verify(User $user, ?string $code): bool
    {
        $result = filled($code)
            && filled($user->two_factor_notification_code_expires_at)
            && $user->two_factor_notification_code === $code
            && $user->two_factor_notification_code_expires_at->isFuture();

        if ($result) {
            $user->update([
                'two_factor_notification_code' => null,
                'two_factor_notification_code_expires_at' => null,
            ]);
        }

        return $result;
    }
}
