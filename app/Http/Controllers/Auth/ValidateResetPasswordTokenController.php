<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\Request\ValidateResetPasswordTokenRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Password;

class ValidateResetPasswordTokenController
{
    public function __invoke(ValidateResetPasswordTokenRequest $request)
    {
        abort_unless(
            filled($user = Password::getUser([
                'email' => $request->input('email'),
            ])),
            Response::HTTP_UNPROCESSABLE_ENTITY,
        );

        abort_unless(
            Password::tokenExists(
                $user,
                $request->input('token')
            ),
            Response::HTTP_UNPROCESSABLE_ENTITY,
        );

        return response(
            status: Response::HTTP_OK
        );
    }
}
