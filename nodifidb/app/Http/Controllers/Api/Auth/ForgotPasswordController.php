<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Hash;

use App\User;
use App\Traits\EmailData;
use App\Http\Controllers\EmailController;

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
        
        $query = (array_key_exists("query",$input)) ? $input['query'] : null;
        
        $rules = array(
            'email' => "required|email",
        );
        $validator = Validator::make($input, $rules);
        if ($validator->fails()) {
            $jsonData = array("status"=>"error", "message" => $validator->errors()->first());
            $code = 400;
        } else {
            
            $users = User::where('email', $input['email'])->get();
            
            if (!empty($users)) {
                
                $body['email'] = $input['email'];
                $body['users'] = array();
                $url = ($input['reset-url']) ? URL::to('password/reset') : null;
                
                foreach ($users as $user) {
                    
                    $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

                    $resetPwdData = [
                        "token" => $this->generatePasswordResetToken($user),
                        "user" => $user,
                        "url" => $url
                    ];
                    
                    array_push($body['users'],$this->getForgotPasswordUserEmailBody((object) $resetPwdData));
                    
                }
                
                $body['organisation'] = $organisation;
                
                $emailData = [
                        'to' => $input['email'],
                        'subject' => $organisation . " Password Setup",
                        'body' =>  $body,
                        'template' => 'emails/templates/bits/forgot-password'
                ];
                
                $email = new EmailController((object) $emailData);
                $email->sendMail();
                
                $jsonData = array("status"=>"success", "message" => "We have emailed your pasword reset link.");
                $code = 200;
                
            } else {
                $jsonData = array("status"=>"error", "message" => "The email does not exist in the platform.");
                $code = 400;
            }
        }
        return response()->json($jsonData,$code);
    }
    
    private function generatePasswordResetToken($user)
    {
        $token = Str::random(255);
        $hashed_token = Hash::make($token);
        DB::table('password_resets')->where('email', $user->email)
                                    ->where('username', $user->username)
                                    ->delete(); //delete any previous reset request
        $pw_reset = DB::table('password_resets')->insert(
                ['email' => $user->email, 'username' => $user->username, 'token' => $hashed_token, 'created_at' => new \DateTime()]
        );
        return $token;
    }
}
