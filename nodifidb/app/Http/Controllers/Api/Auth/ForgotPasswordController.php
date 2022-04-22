<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EmailController;
use App\Traits\EmailData;
use App\User;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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

    use EmailData , SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('guest');
    }

    public function forgotPassword(Request $request)
    {
        $input = $request->input('data.attributes', []);

        $validator = Validator::make($input, [
            'email' => [
                'required',
                'email',
                Rule::exists(User::class)->where('active', 1),
            ],
            'reset-url' => [
                'sometimes',
                'url',
                function ($attribute, $value, $fail) {
                    $host = parse_url($value, PHP_URL_HOST);

                    if (! Str::is($host, getNodifiCloudDomain())) {
                        $fail("The specified {$attribute} is invalid");
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first(),
            ], 400);
        }

        $user = User::firstWhere([
            'email' => $input['email'],
            'active' => 1,
        ]);

        $this->sendResetEmail($user, $input);

        return response()->json([
            ['status'=>'success', 'message' => 'We have emailed your password reset link.'],
            200,
        ]);
    }

    private function generatePasswordResetToken($user)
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
        if (blank($url = data_get($input, 'reset-url'))) {
            return null;
        }

        $parsed = parse_url($url);
        $query = tap([], fn (&$q) => parse_str($parsed['query'] ?? '', $q));

        return vsprintf('%s://%s/%s?%s', [
            $parsed['scheme'],
            $parsed['host'],
            trim($parsed['path'] ?? '', '/'),
            http_build_query(array_merge($query, [
                'token' => $token,
            ])),
        ]);
    }

    private function sendResetEmail($user, $input): void
    {
        $token = $this->generatePasswordResetToken($user);
        $url = $this->generateTokenUrl($input, $token);

        (new EmailController((object) [
            'to' => $user->email,
            'subject' => 'Nodifi Password Setup',
            'body' =>  $this->getForgotPasswordUserEmailBody((object) [
                'token' => $token,
                'user' => $user,
                'url' => $url,
            ]),
            'template' => 'emails/templates/bits/forgot-password',
        ]))->sendMail();
    }
}
