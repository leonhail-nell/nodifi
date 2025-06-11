<?php

namespace App\Providers;

use App\Actions\Fortify\PrepareTokenOrAuthenticatedSession;
use App\Actions\Fortify\PreventLoginIfMyCrmUser;
use App\Actions\Fortify\PreventLoginIfNodifiCrmUser;
use App\Actions\Fortify\RedirectIfTwoFactorConfirmed;
use App\Actions\Fortify\RedirectToTwoFactorSetup;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Laravel\Fortify\Actions\AttemptToAuthenticate;
use Laravel\Fortify\Actions\EnsureLoginIsNotThrottled;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Responses\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Http\Responses\SuccessfulPasswordResetLinkRequestResponse;

class FortifyServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->bootViews();

        Fortify::authenticateUsing(function (Request $request) {
            $user = User::where('email', $request->input(Fortify::username()))
                ->orWhere('username', $request->input(Fortify::username()))
                ->active()
                ->first();

            if (
                $user && filled($user->password)
                && Hash::check($request->password, $user->password)
                && $this->checkPlatformAccess($user)
            ) {
                return $user;
            }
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
            $email = (string) $request->email;

            return Limit::perMinute(5)->by($email.$request->ip());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        if (isAfx()) {
            ResetPassword::toMailUsing(function ($user, string $token) {
                return (new MailMessage())
                    ->subject('Reset Account Password | Asset Finance Exchange')
                    ->from(config('mail.from.afx.address'), config('mail.from.afx.name'))
                    ->view('emails.templates.asset-finance-exchange.reset-password', [
                        'body' => [
                            'name' => $user->name,
                            'url' => route('password.reset', ['token' => $token, 'email' => $user->email]),
                        ],
                    ]);
            });
        }

        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
    }

    public function bootViews(): void
    {
        Fortify::loginView(function () {
            return $this->appView() ?? Inertia::render(isAfx() ? 'Afx/Auth/LoginPage' : 'Auth/LoginPage', [
                'canResetPassword' => Route::has('password.request'),
                'status' => session('status'),
            ]);
        });

        Fortify::requestPasswordResetLinkView(function () {
            return $this->appView() ?? Inertia::render(isAfx() ? 'Afx/Auth/ForgotPasswordPage' : 'Auth/ForgotPasswordPage', [
                'status' => session('status'),
            ]);
        });

        Fortify::resetPasswordView(function (Request $request) {
            return $this->appView() ?? Inertia::render(isAfx() ? 'Afx/Auth/ResetPasswordPage' : 'Auth/ResetPasswordPage', [
                'email' => $request->input('email'),
                'token' => $request->route('token'),
            ]);
        });

        Fortify::confirmPasswordView(function () {
            return $this->appView() ?? Inertia::render(isAfx() ? 'Afx/Auth/ConfirmPasswordPage' : 'Auth/ConfirmPasswordPage');
        });

        Fortify::twoFactorChallengeView(function () {
            return $this->appView() ?? Inertia::render(isAfx() ? 'Afx/Auth/TwoFactorChallenge' : 'Auth/TwoFactorChallenge');
        });
    }

    public function register(): void
    {
        $this->app->extend(
            FailedPasswordResetLinkRequestResponse::class,
            fn () => new SuccessfulPasswordResetLinkRequestResponse(Password::RESET_LINK_SENT)
        );
    }

    private function checkPlatformAccess(User $user): bool
    {
        return ($user->isAfxUser() && isAfx())
            || ($user->isNodifiUser() && isNodifi());
    }

    private function appView()
    {
        if (isAfx()) {
            return view('afx');
        }

        if (isPartnerPortal()) {
            return view('partner-portal');
        }

        if (isNodifiPortal()) {
            return view('nodifi');
        }
    }
}
