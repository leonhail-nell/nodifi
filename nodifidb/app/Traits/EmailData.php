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
            'tenant' => getCurrentTenant(),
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
        $urlRedirect = $data->urlRedirect;
        $guid        = $data->application->guid;
        $user        = $data->user;

        $reset = new ResetPasswordController();
        $token = $reset->generatePasswordResetToken($user->email);

		$urlRedirect = empty($urlRedirect) ? null : "$urlRedirect?app=$guid&token=$token";

        $data = [
	        'token'             => $token,
            'guid'              => $guid,
            'urlRedirect'       => $urlRedirect,
            'tenant'            => getCurrentTenant(),
            'applicant-details' => [
                'email'    =>  $user->email,
                'username' =>  $user->username
            ]
        ];

        return $data;
    }

    public function getFlowCompletedByApplicantBody($application, $applicant, $applicantPerson)
    {
        $applicantName = $applicantPerson ?
                        "$applicantPerson->first_name $applicantPerson->middle_name $applicantPerson->last_name" :
                        'Guest User';

        $nodifiCloudUrl = getNodifiCloudUrl();
        $group = $application->group()->first();
        $slug = $group->slug;

        return [
            'tenant'    => getCurrentTenant(),
            'applicant' => [
                'name'     => $applicantName,
                'username' => $applicant->username ?? 'N/A',
                'email'    => $applicant->email ?? 'N/A',
            ],
            'url' => "https://$nodifiCloudUrl/$slug/applications/invite-completed-landing?app=".$application->guid,
        ];
    }
    
    public static function getErrorPushtoSF($data)
    {
        return [
            'application-id' => $data->record,
            'sf-error-message' => $data->message,
            'sf-object' => $data->objectAPI,
            'tenant' => explode(".", tenant()->domains[0])[0]
        ];
    }
    
    public function getErrorFileNoteBody($data)
    {
        return [
            'file-note-body' => $data->Body__c,
            'sf-lead-id' => $data->Lead__c,
            'application-id' => $data->Application_Id,
            'tenant' => explode(".", tenant()->domains[0])[0],
        ];
        
    }
}

?>
