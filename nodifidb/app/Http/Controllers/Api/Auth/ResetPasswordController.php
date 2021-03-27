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
use App\Http\Helpers\Auth\ResetPasswordProcess;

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
        //$this->middleware('guest');
    }
    
    public function showForm(Request $request)
    {
        $token = $request->input("token");
        $email = $request->input("email");
        $username = $request->input("username");
        
        $user = User::where("email",$email)
                      ->where("username",$username)
                      ->first();
        
        return [
            'token' => $token,
            'user'  => $user
        ];
    }
    
    public function resetPassword(Request $request)
    {
        $data = DataHelpers::sanitiseConfirmPasswordPayload($request->input());
        $input = $data['data']['attributes'];
        $rules = array(
            'token' => 'required',
            'username' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        );
        
        if(!isset($input['token'])){
            $input['token'] = $this->generatePasswordResetToken($input['email']);
        }
        
        $validator = Validator::make($input, $rules);
        
        if ($validator->fails()) {
            
            $jsonData = array("status"=>"error", "message" => $validator->errors()->first());
            $code = 400;
            
        } else {
            
            try {
                
                $process = new ResetPasswordProcess;
                
                $response = $process->reset($input, function ($user, $password) {
                    $user->password = Hash::make($password);
                    $user->save();
                });
                
                list($jsonData,$code) = $this->getPasswordResponse($response);
                
                            
            } catch (\Exception $ex) {
                if (isset($ex->errorInfo[2])) {
                    $msg = $ex->errorInfo[2];
                } else {
                    $msg = $ex->getMessage();
                }
                $jsonData = array("status"=>"error", "message" => $msg);
                $code = 400;
            }
        }
        return response()->json($jsonData,$code);
    }
    
    public function getPasswordResponse($response)
    {
        
        switch($response){
                    
            case Password::PASSWORD_RESET:
                $jsonData = array("status"=>"success", "message" => "Password reset successfully.");
                $code = 200;
            break;
            
            case Password::INVALID_USER:
                $jsonData = array("status"=>"error", "message" => "Password NOT reset successfully. User does not exist in the platform.");
                $code = 400;
            break;
            
            case Password::INVALID_TOKEN:
                $jsonData = array("status"=>"error", "message" => "Password NOT reset successfully. Invalid Token.");
                $code = 400;
            break;
            
            default:
            break;
        }
        
        return array($jsonData,$code);
        
    }
    
    public function generatePasswordResetToken($email)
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
