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
        $domain = tenant()->domains;
        $url = (empty($data->url)) ? config('app.web_url') : $data->url;
        $tenant = explode('.', array_pop($domain))[0];
        $application = $data->application;
        $user = $data->user;
        $group = $application->group->slug;

        $reset = new ResetPasswordController();
        $token = $reset->generatePasswordResetToken($user->email);

		$url = empty($data->url) ? null : $data->url."?app=". $application->guid . '&token='.$token;

        $data = [
	        'token' => $token,
            'guid' => $application->guid,
            'url' => $url,
            'tenant' => explode(".", tenant()->domains[0])[0],
            'applicant-details' => [
                        'email' =>  $user->email,
                        'username' =>  $user->username
                    ]
        ];

        return $data;
    }

    public function getFlowCompletedByApplicantBody($application, $applicant, $applicantPerson)
    {
        $centralDomain = config('app.env') == "production" ? 'nodifi' : '1nodifi';

        $applicantName = $applicantPerson ?
                        "$applicantPerson->first_name $applicantPerson->middle_name $applicantPerson->last_name" :
                        'Guest User';

        $tenant = explode(".", tenant()->domains[0])[0];
        $group = $application->group()->first();
        $slug = $group->slug;

        return [
            'tenant'    => $tenant,
            'applicant' => [
                'name'     => $applicantName,
                'username' => $applicant->username ?? 'N/A',
                'email'    => $applicant->email ?? 'N/A',
            ],
            'url' => "https://$tenant.$centralDomain.cloud/$slug/applications/invite-completed-landing?app=".$application->guid,
        ];
    }

    public function getWelcomeEmailBody() {

        $tenant = explode(".", tenant()->domains[0])[0];
        $domain = config('app.env') == 'local' ? config('tenancy.central_domain') : 'nodifi.cloud';

        return [
            'tenant' => ucfirst($tenant),
            'url'    => "https://$tenant.$domain",
        ];
    }

}

?>