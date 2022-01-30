<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EmailController;
use App\Traits\EmailData;
use App\User;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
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
        $data = $request->input()['data'];

        $input = $data['attributes'];

        $rules = [
            'email' => 'required|email',
        ];
        $validator = Validator::make($input, $rules);

        if ($validator->fails()) {
            $jsonData = ['status'=>'error', 'message' => $validator->errors()->first()];
            $code = 400;
        } else {
            $user = User::where('email', $input['email'])
                          ->where('active', 1)
                          ->first();

            if (! empty($user)) {
                $url = $input['reset-url'] ? $input['reset-url'] : null;

                $resetPwdData = [
                    'token' => $this->generatePasswordResetToken($user),
                    'user' => $user,
                    'url' => $url,
                ];

                $emailData = [
                    'to' => $user->email,
                    'subject' => 'Nodifi Password Setup',
                    'body' =>  $this->getForgotPasswordUserEmailBody((object) $resetPwdData),
                    'template' => 'emails/templates/bits/forgot-password',
                ];

                $email = new EmailController((object) $emailData);
                $email->sendMail();

                $jsonData = ['status'=>'success', 'message' => 'We have emailed your password reset link.'];
                $code = 200;
            } else {
                $jsonData = ['status'=>'error', 'message' => 'The email does not exist in the platform.'];
                $code = 400;
            }
        }

        return response()->json($jsonData, $code);
    }

    private function generatePasswordResetToken($user)
    {
        $token = Str::random(255);
        $hashed_token = Hash::make($token);
        DB::table('password_resets')->where('email', $user->email)
                                    ->delete(); //delete any previous reset request
        $pw_reset = DB::table('password_resets')->insert(
                ['email' => $user->email, 'token' => $hashed_token, 'created_at' => new \DateTime()]
        );

        return $token;
    }
}
