<?php

namespace App\Traits;
use App\Http\Controllers\Api\Auth\ResetPasswordController;

trait EmailData
{
    /**
     * note: MOVING FORWARD, please use this function to generate email data
     */
    public function getEmailData($template, ...$args) {

        if ( !method_exists($this, $template) ) {
            abort(500, "Email Template Function [$template] does not exist.");
        }

        // - $template is the emaildata function
        return $this->$template($args);
    }

    private function welcomeUsers($data) {

        list($to) = $data;

        return [
            'to'       => $to,
            'subject'  => 'Welcome!',
            'body'     => [
                'tenant' => getCurrentTenant(),
                'url'    => getNodifiCloudUrl(),
            ],
            'template' => 'emails/templates/users/welcome',
        ];
    }

    // note: OLD System below. For Refactoring. Must return whole email data, not just the body.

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
        $url = (empty($data->url)) ? config('app.web_url') : $data->url;
        $application = $data->application;
        $user = $data->user;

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
    
    public function getErrorFileNoteBody($data)
    {
        return [
            'file-note-body' => $data->Body__c,
            'sf-lead-id' => $data->Lead__c,
            'lead-id' => $data->Lead_Id,
            'application-id' => $data->Application_Id,
            'tenant' => explode(".", tenant()->domains[0])[0],
        ];
    }
}

?>