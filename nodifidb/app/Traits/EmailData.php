<?php

namespace App\Traits;
use App\Models\Flex\Step;


trait EmailData
{

    public function getWelcomeEmailTemplate($user)
    {
        $role = isset($user->role) ? $user->role->name : "staff";

        switch ($role) {
            case 'applicant':
                return 'emails/templates/users/applicant/welcome';
                break;
            default:
                return 'emails/templates/users/staff/welcome';
                break;
        }

    }
    
    public function getCompletedFlowEmailTemplate($supportType)
    {
        switch ($role) {
            case 'Sales Support':
                return 'emails/templates/internal/sales-support/completed-flow';
                break;
            default:
                return 'emails/templates/internal/salesforce-support/completed-flow';
                break;
        }

    }

    public function getFlowLastStep($application)
    {
        $flowStatus = $application->flowStatuses->first();
        $flow = $flowStatus->flow;

        $step = Step::where('name', 'Submit')->where('flow_id', $flow->id)->first();

        if ($step) {
            return $step->index;
        }
    }

    public function registeredUser($data)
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
    
    public function completedApp($data)
    {
        $title = 'Application Form Received';
        // $application = $data->application;

        // $applicant_details = [
        //     'name' => $application->name,
        //     'phone' => $application->phone,
        //     'email' => $application->email
        // ];

        $data = [
            'title' => $title,
        //     'applicant_details' => $applicant_details
        ];
        
        return $data;
    }
    
    public function completedFlow($data, $supportType)
    {
        $title = 'Completed Flow '.$supportType;
        
        $data = [
            'title' => $title
        ];
        
        return $data;
    }

}

?>