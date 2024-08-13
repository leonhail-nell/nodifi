<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Helpers\Auth\ResetPasswordProcess;
use App\Http\Helpers\DataHelpers;
use App\User;
use Exception;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    public function showForm(Request $request)
    {
        $token = $request->input('token');
        $email = $request->input('email');
        $username = $request->input('username');

        $user = User::firstWhere([
            'email' => $email,
            'username' => $username,
        ]);

        return [
            'token' => $token,
            'user' => $user,
        ];
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $data = DataHelpers::sanitiseConfirmPasswordPayload($request->input());
        $input = data_get($data, 'data.attributes');

        Validator::make($input, [
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::defaults(),
            ],
        ])->validate();

        try {
            $process = new ResetPasswordProcess();

            $response = $process->reset($input, function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            });

            [$jsonData, $code] = $this->getPasswordResponse($response);
        } catch (Exception $ex) {
            if (isset($ex->errorInfo[2])) {
                $msg = $ex->errorInfo[2];
            } else {
                $msg = $ex->getMessage();
            }
            $jsonData = ['status' => 'error', 'message' => $msg];
            $code = 400;
        }

        return response()->json($jsonData, $code);
    }

    public function getPasswordResponse($response)
    {
        $jsonData = $code = null;

        switch ($response) {
            case Password::PASSWORD_RESET:
                $jsonData = ['status' => 'success', 'message' => 'Password reset successfully.'];
                $code = 200;

                break;

            case Password::INVALID_USER:
                $jsonData = ['status' => 'error', 'message' => 'Password NOT reset successfully. User does not exist in the platform.'];
                $code = 400;

                break;

            case Password::INVALID_TOKEN:
                $jsonData = ['status' => 'error', 'message' => 'Password NOT reset successfully. Invalid Token.'];
                $code = 400;

                break;

            default:
                break;
        }

        return [$jsonData, $code];
    }
}
