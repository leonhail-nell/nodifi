<?php

declare(strict_types=1);

namespace App\Actions\Fortify\TwoFactorHandlers;

use App\User;

class ResolveTwoFactorHandlerForUser
{
    public function __construct(
        private AppTwoFactorHandler $appTwoFactorHandler,
        private NotificationTwoFactorHandler $notificationTwoFactorHandler,
    ) {}

    public function __invoke(User $user): TwoFactorHandler
    {
        return match (true) {
            $user->isCustomerPortalUser(), $user->isIntroducerUser() => $this->notificationTwoFactorHandler,
            default => $this->appTwoFactorHandler,
        };
    }
}
