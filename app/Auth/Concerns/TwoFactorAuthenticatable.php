<?php

declare(strict_types=1);

namespace App\Auth\Concerns;

use App\Enums\Platform;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\TwoFactorAuthenticatable as BaseTwoFactorAuthenticatable;

trait TwoFactorAuthenticatable
{
    use BaseTwoFactorAuthenticatable;

    public function twoFactorQrCodeUrl()
    {
        return app(TwoFactorAuthenticationProvider::class)->qrCodeUrl(
            match ($this->platform) {
                Platform::CustomerPortal->value => sprintf('%s Customer Portal', $this->defaultGroup?->name),
                Platform::IntroducerPortal->value => sprintf('%s Referral Portal', $this->defaultGroup?->destinationGroup?->name),
                default => $this->platform,
            },
            $this->{Fortify::username()},
            (Model::$encrypter ?? Crypt::getFacadeRoot())->decrypt($this->two_factor_secret)
        );
    }
}
