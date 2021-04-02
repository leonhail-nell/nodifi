<?php

namespace App\Traits;
use App\Models\Flex\Step;
use App\Http\Controllers\Api\Auth\ResetPasswordController;

trait EmailData
{

    public function getregisteredUserEmailBody($data)
    {
        $title = 'User Registered';
        $user = $data->user;

        $user_details = [
            'username' => $user->username,
            'email' => $user->email
        ];

        $data = [
            'title' => $title,
            'user-details' => $user_details
        ];
        
        return $data;
    }
    
    public function getForgotPasswordUserEmailBody($data)
    {
	    
        $user = $data->user;

        $user_details = [
            'username' => $user->username,
            'email' => $user->email,
        ];

        $data = [
            'user-details' => $user_details,
            'token' => $data->token,
            'reset-url' => $data->url,
            'tenant' => explode(".", tenant()->domains[0])[0],
        ];
        
        return $data;
    }
    
    public function getsubmittedAppEmailBody($data, $supportType)
    {
        $title = 'Completed Flow '.$supportType;
        $application = $data->application->primaryApplicant();
        
        $name = $application->first_name." ".$application->last_name;
        
        $applicant_details = [
            'name' => $name,
            'phone' => $application->mobile_phone,
            'email' => $application->email
        ];

        $data = [
            'title' => $title,
            'applicant-details' => $applicant_details
        ];
        
        return $data;
    }
    
    public function getInviteApplicantEmailBody($data)
    {
        $title = 'Invite to edit - Applicant';
        $domain = tenant()->domains;
        $url = config('app.web_url');
        $tenant = explode('.', array_pop($domain))[0];
        $application = $data->application;
        $user = $data->user;
        $group = $application->group->slug;
        
        $reset = new ResetPasswordController();
        $token = $reset->generatePasswordResetToken($user->email);

/*
        $protocol = stripos($_SERVER['SERVER_PROTOCOL'], 'https') === 0 ? 'https://' : 'http://';
        $url = preg_replace("(^https?://)", "", $url);   
        $app_url = $protocol .$tenant.'.'.$url."/".$group."/invite-landing?app=". $application->guid . '&token='.$token;
*/
		$app_url = "TO DO: This needs to be provided in the request, maybe something like: applications?invite[email]=some@email.com&invite[url]=https://some.url.com/som/path?app=". $application->guid . '&token='.$token;	


        $data = [
            'title'             => $title,
            'guid'              => $application->guid,
            'app-url'           => $app_url,
            'applicant-details' => [
                        'email' =>  $user->email
                    ]
        ];
        
        return $data;
    }

}

?>