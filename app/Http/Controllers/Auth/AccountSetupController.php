<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Enums\TermSlug;
use App\Http\Controllers\Auth\Request\AccountSetupRequest;
use App\Models\Application\Commitment;
use App\Models\Application\Term;
use App\User;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\CompletePasswordReset;
use Laravel\Fortify\Contracts\ResetsUserPasswords;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Requests\LoginRequest;

class AccountSetupController extends AuthenticatedSessionController
{
    public function __construct(
        protected StatefulGuard $statefulGuard,
        protected ResetsUserPasswords $resetsUserPasswords,
        protected CompletePasswordReset $completePasswordReset,
    ) {
        $this->guard = $statefulGuard;
    }

    public function __invoke(
        AccountSetupRequest $request,
    ) {
        $status = Password::broker(config('fortify.passwords'))->reset(
            $request->only(Fortify::email(), 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $this->resetsUserPasswords->reset($user, $request->all());

                $this->completePasswordReset->__invoke(
                    $this->guard,
                    $user
                );
            }
        );

        throw_unless(
            $status === Password::PASSWORD_RESET,
            ValidationException::withMessages([
                'email' => [$status],
            ])
        );

        /** @var User $user */
        $user = Auth::getProvider()->retrieveByCredentials([
            'email' => $request->input('email'),
        ]);

        $commitment = Commitment::create([
            'committer_user_id' => $user->id,
        ]);

        $commitment->terms()->attach(
            Term::query()
                ->forSlug(TermSlug::PortalTermsOfUseAndPrivacyPolicy)
                ->firstOrFail()
                ->id,
        );

        return $this->loginPipeline(LoginRequest::createFrom($request))->then(function ($request) use ($status) {
            return response()->json([
                'status' => $status,
            ]);
        });
    }
}
