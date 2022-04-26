<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EmailController;
use App\Http\Requests\Api\Auth\ForgotPasswordRequest;
use App\Traits\EmailData;
use App\User;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use EmailData, SendsPasswordResetEmails;

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $this->sendResetEmail($request->validated());

        return response()->json([
            ['status'=>'success', 'message' => 'We have emailed your password reset link.'],
            200,
        ]);
    }

    private function generatePasswordResetToken($user): string
    {
        return tap(Str::random(255), function ($token) use ($user) {
            DB::table('password_resets')->updateOrInsert([
                'email' => $user->email,
            ], [
                'token' => Hash::make($token),
                'created_at' => Date::now(),
            ]);
        });
    }

    private function generateTokenUrl(array $input, string $token): ?string
    {
        if (blank($url = data_get($input, 'data.attributes.reset-url'))) {
            return null;
        }

        $queryParams = tap([], fn (&$query) => parse_str(parse_url($url, PHP_URL_QUERY), $query));

        return Utils::uriFor($url)->withQuery(http_build_query(array_merge($queryParams, [
            'token' => $token,
        ])))->__toString();
    }

    private function sendResetEmail($input): void
    {
        $user = User::firstWhere([
            'email' => data_get($input, 'data.attributes.email'),
            'active' => 1,
        ]);

        $token = $this->generatePasswordResetToken($user);

        (new EmailController((object) [
            'to' => $user->email,
            'subject' => 'Nodifi Password Setup',
            'body' =>  $this->getForgotPasswordUserEmailBody((object) [
                'token' => $token,
                'user' => $user,
                'url' => $this->generateTokenUrl($input, $token),
            ]),
            'template' => 'emails/templates/bits/forgot-password',
        ]))->sendMail();
    }
}
