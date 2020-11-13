<?php

namespace App\Traits;
use App\Models\Flex\Step;


trait EmailData
{

    public function getEmailTemplate($eventRole)
    {
        switch ($eventRole) {
	        
	        // applicant
	        
            case 'applicant.welcome':
                return 'emails/templates/users/applicant/welcome';
                break;
                
            case 'applicant.invite-to-edit':
                return 'emails/templates/users/applicant/invite-to-edit';
                break;
            
            // staff    
            
            case 'staff.welcome':
                return 'emails/templates/users/staff/welcome';
                break;
                
            case 'forgot.password':

                return 'emails/templates/bits/forgot-password';
                break;
            case 'submitted.app.sales':
                
            // sales-support
                
            case 'sales-support.completed-flow':
                return 'emails/templates/internal/sales-support/completed-flow';
                break;
            
            // salesforce-support
                
            case 'salesforce-support.completed-flow':
                return 'emails/templates/internal/salesforce-support/completed-flow';
                break;
                
            // default
            
            default:
                break;
        }

    }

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
        $title = 'Reset Your Password';
        $user = $data->user;

        $user_details = [
            'username' => $user->username,
            'email' => $user->email,
        ];

        $data = [
            'title' => $title,
            'user-details' => $user_details,
            'token' => $data->token,
            'url' => $data->url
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

}

?>