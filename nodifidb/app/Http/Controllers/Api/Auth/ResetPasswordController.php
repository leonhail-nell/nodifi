<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

use App\User;
use App\Http\Helpers\DataHelpers;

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

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }
    
    public function showForm(Request $request)
    {
        $token = $request->route("token");
        $email = $request->route("email");
        
        $user = User::where("email",$email)->first();
        
        return [
            'token' => $token,
            'email' => $email,
            'user'  => $user
        ];
    }
    
    public function resetPassword(Request $request)
    {
        $data = DataHelpers::sanitiseConfirmPasswordPayload($request->input());
        $input = $data['data']['attributes'];
        $rules = array(
            'token' => 'sometimes',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        );
        
        if(!isset($input['token'])){
            $input['token'] = $this->generatePasswordResetToken($input['email']);
        }
        
        $validator = Validator::make($input, $rules);
        
        if ($validator->fails()) {
            
            $arr = array("status" => 400, "message" => $validator->errors()->first());
            
        } else {
            
            try {
                
                $response = Password::reset($input, function ($user, $password) {
                    $user->password = Hash::make($password);
                    $user->save();
                });
                
                if($response == Password::PASSWORD_RESET)
                    $arr = array("status" => 200, "message" => "Password reset successfully.");
                else
                    $arr = array("status" => 400, "message" => "Password NOT reset successfully.");
                            
            } catch (\Exception $ex) {
                if (isset($ex->errorInfo[2])) {
                    $msg = $ex->errorInfo[2];
                } else {
                    $msg = $ex->getMessage();
                }
                $arr = array("status" => 400, "message" => $msg);
            }
        }
        return response()->json($arr);
    }
    
    private function generatePasswordResetToken($email)
    {
        $token = Str::random(255);
        $hashed_token = Hash::make($token);
        DB::table('password_resets')->where('email', $email)->delete(); //delete any previous reset request
        $pw_reset = DB::table('password_resets')->insert(
                ['email' => $email, 'token' => $hashed_token, 'created_at' => new \DateTime()]
        );
        return $token;
    }
}
