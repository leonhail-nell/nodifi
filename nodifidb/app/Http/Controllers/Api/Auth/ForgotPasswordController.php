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
        $this->middleware('guest');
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
            $arr = array("status" => 400, "message" => $validator->errors()->first());
        } else {
            
            $user = User::where('email', $input['email'])->first();
            
            if (!empty($user)) {

                $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

                $resetPwdData = [
                    "token" => $this->generatePasswordResetToken($user),
                    "user" => $user,
                    "url" => URL::to('password/reset'),
                    "query" => $query
                ];

                $emailData = [
                        'to' => $user->email,
                        'subject' => $organisation . " Password Setup",
                        'body' =>  $this->getForgotPasswordUserEmailBody((object) $resetPwdData),
                        'template' => $this->getEmailTemplate('forgot.password')
                ];

                $email = new EmailController((object) $emailData);
                $email->sendMail();
                
                $arr = array("status" => 200, "message" => "We have emailed your pasword reset link!");
                
            } else {
                $arr = array("status" => 400, "message" => 'The email account does not exist in the platform.');
            }
        }
        return response()->json($arr);
    }
    
    private function generatePasswordResetToken($user)
    {
        $token = Str::random(255);
        $hashed_token = Hash::make($token);
        DB::table('password_resets')->where('email', $user->email)->delete(); //delete any previous reset request
        $pw_reset = DB::table('password_resets')->insert(
                ['email' => $user->email, 'token' => $hashed_token, 'created_at' => new \DateTime()]
        );
        return $token;
    }
}
