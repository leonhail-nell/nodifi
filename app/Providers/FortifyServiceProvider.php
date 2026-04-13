<?php

namespace App\Providers;

use App\Actions\Fortify\Data\Responses\PasswordResetResponse;
use App\Actions\Fortify\PrepareTokenOrAuthenticatedSession;
use App\Actions\Fortify\PreventLoginIfMyCrmUser;
use App\Actions\Fortify\PreventLoginIfNodifiCrmUser;
use App\Actions\Fortify\RedirectIfTwoFactorConfirmed;
use App\Actions\Fortify\RedirectToTwoFactorSetup;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Enums\Platform;
use App\Http\Controllers\Auth\Request\TwoFactorLoginRequest;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Actions\AttemptToAuthenticate;
use Laravel\Fortify\Actions\EnsureLoginIsNotThrottled;
use Laravel\Fortify\Contracts\PasswordResetResponse as PasswordResetResponseContract;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Requests\TwoFactorLoginRequest as RequestsTwoFactorLoginRequest;
use Laravel\Fortify\Http\Responses\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Http\Responses\SuccessfulPasswordResetLinkRequestResponse;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->bootViews();

        Fortify::authenticateUsing(function (Request $request) {
            $user = Auth::getProvider()->retrieveByCredentials([
                'email' => $request->input(Fortify::username()),
            ]) ?? Auth::getProvider()->retrieveByCredentials([
                'username' => $request->input(Fortify::username()),
            ]);

            return ($user && Hash::check($request->input('password'), $user->getAuthPassword())) ? $user : null;
        });

        Fortify::authenticateThrough(function (Request $request) {
            return array_filter([
                config('fortify.limiters.login') ? null : EnsureLoginIsNotThrottled::class,
                PreventLoginIfMyCrmUser::class,
                PreventLoginIfNodifiCrmUser::class,
                RedirectToTwoFactorSetup::class,
                Features::enabled(Features::twoFactorAuthentication()) ? RedirectIfTwoFactorConfirmed::class : null,
                AttemptToAuthenticate::class,
                PrepareTokenOrAuthenticatedSession::class,
            ]);
        });

        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $email = (string) $request->input('email');

            return Limit::perMinute(5)->by($email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('two-factor-resend', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
    }

    public function bootViews(): void
    {
        Fortify::loginView(function () {
            return $this->appView();
        });

        Fortify::requestPasswordResetLinkView(function () {
            return $this->appView();
        });

        Fortify::resetPasswordView(function (Request $request) {
            return $this->appView();
        });

        Fortify::confirmPasswordView(function () {
            return $this->appView();
        });

        Fortify::twoFactorChallengeView(function () {
            return $this->appView();
        });
    }

    public function register(): void
    {
        $this->app->extend(
            FailedPasswordResetLinkRequestResponse::class,
            fn () => new SuccessfulPasswordResetLinkRequestResponse(Password::RESET_LINK_SENT)
        );

        $this->app->singleton(
            RequestsTwoFactorLoginRequest::class,
            TwoFactorLoginRequest::class,
        );

        $this->app->singleton(
            PasswordResetResponseContract::class,
            PasswordResetResponse::class
        );
    }

    private function appView()
    {
        $type = Context::get('platform')?->type;

        return match (true) {
            $type === Platform::Afx => view('afx'),
            $type === Platform::IntroducerPortal => view('introducer-portal'),
            $type === Platform::Nodifi => view('nodifi'),
            $type === Platform::CustomerPortal => view('customer-portal'),
            default => abort(404),
        };
    }
}
