<?php

namespace App\Providers;

use App\Actions\Fortify\PrepareTokenOrAuthenticatedSession;
use App\Actions\Fortify\PreventLoginIfMyCrmUser;
use App\Actions\Fortify\PreventLoginIfNodifiCrmUser;
use App\Actions\Fortify\RedirectIfTwoFactorConfirmed;
use App\Actions\Fortify\RedirectToTwoFactorSetup;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Enums\Platform;
use App\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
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
            $user = User::query()
                ->where(
                    fn (Builder $query) => $query
                        ->where('email', $request->input(Fortify::username()))
                        ->orWhere('username', $request->input(Fortify::username()))
                )
                ->when(Context::has('platform-group'), function ($query) {
                    $query->whereHas('defaultGroup', function ($query) {
                        $query->where('destination_group_id', Context::get('platform-group')?->id);
                    });
                })
                ->when(Context::has('platform') && ! Context::get('platform')->isNodifi(), function ($query) {
                    $query->where('platform', Context::get('platform')?->type->value);
                })
                ->when(tenancy()->initialized, fn ($query) => $query->active())
                ->first();

            if (
                $user
                && filled($user->password)
                && Hash::check($request->password, $user->password)
            ) {
                return $user;
            }
        });

        Fortify::authenticateThrough(function (Request $request) {
            return array_filter([
                config('fortify.limiters.login') ? null : EnsureLoginIsNotThrottled::class,
                PreventLoginIfMyCrmUser::class,
                PreventLoginIfNodifiCrmUser::class,
                tenancy()->initialized ? RedirectToTwoFactorSetup::class : null,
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

    private function appView()
    {
        $type = Context::get('platform')?->type;

        return match (true) {
            isAfx() || $type === Platform::Afx => view('afx'),
            isIntroducerPortal() || $type === Platform::IntroducerPortal => view('introducer-portal'),
            isNodifiPortal() || $type === Platform::Nodifi => view('nodifi'),
            isCustomerPortal() || $type === Platform::CustomerPortal => view('customer-portal'),
            default => null,
        };
    }
}
