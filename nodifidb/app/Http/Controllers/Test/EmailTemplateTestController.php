<?php

namespace App\Http\Controllers\Test;


use App\Http\Controllers\Controller;
use App\Http\Controllers\EmailController;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;

class EmailTemplateTestController extends Controller
{

    /**
     * Basic examples for showing relationships
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $bladeFile = $request->route('blade_file');
        
        $to = "leonhail.paypa@positivegroup.com.au";
        $bodyData = [
            "first_name" => "Test",
            "last_name" => "Here"
        ];
        
        $emailData = [
            'to' => $to,
            'subject' => "This is just a test. Please ignore. ",
            'body' =>  $bodyData,
            'template' => 'emails/templates/users/applicant/'.$bladeFile,
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
        
        
        if (count(Mail::failures()) > 0) {
           echo "Email not sent!";
        } else {
           echo "Email has been sent!";
        }
        
        
        
    }

}
