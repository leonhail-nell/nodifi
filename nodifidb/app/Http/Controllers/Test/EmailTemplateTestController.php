<?php

namespace App\Http\Controllers\Test;


use App\Http\Controllers\Controller;
use App\Http\Controllers\EmailController;
use Illuminate\Http\Request;
use App\Tenant;
use View;

use Illuminate\Support\Facades\Mail;

class EmailTemplateTestController extends Controller
{

    protected $tenant;
    
    /**
     * Basic examples for showing relationships
     *
     * @return Response
     */
    public function index(Request $request)
    {
	    
        $domain = tenant()->domains;
        $this->tenant = explode('.', array_pop($domain))[0];
	        
	    $to = $request->query('to');
	        
        if (!$to) {
	       echo "Error. '?to={send-to-email-address}' query required.";
	       die();
        }
	        
	    if (!$request->query('template')) {
		    
        	View::share('to', $to);
        	View::share('tenant', $this->tenant);
        	
        
		    return view('emails.email-tester');
		    
	    } else {
	    
	        $bladeFile = $request->query('template');
	        
		    switch ($bladeFile) {
			    
			     case "users.applicant.invite-to-edit" :
			        $bodyData = $this->bodyInviteToEdit();
			        break;
			    
			     case "users.applicant.welcome" :
			        $bodyData = $this->bodyWelcome();
			        break;
			    
			     case "users.applicant.completed-flow" :
			        $bodyData = $this->bodyCompletedFlow();
			        break;
	        
	        }
	        
	        $emailData = [
	            'to' => $to,
	            'subject' => "This is just a test. Please ignore. ",
	            'body' =>  $bodyData,
	            'template' => 'emails/templates/'.$bladeFile,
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
    
    protected function bodyInviteToEdit() {
	    
	    return [
		    "tenant" => $this->tenant,
		    "url" => config('app.url'), // just using base url
            "applicant-details" => [
	          	"username"	=> "test-user",
	          	"email" 	=> "hello@something.com",
            ],
            "guid" => "12345678-1234-1234-1234-1234567890ab",
            "token" => "TOKEN-TOKEN-TOKEN-TOKEN-TOKEN-TOKEN",
	    ];
    }
    
    protected function bodyWelcome() {
	    
	    return [
		    "tenant" => $this->tenant,
            "title" => "Some Title",
            "user-details" => [
	          	"username"	=> "test-user",
	          	"email" 	=> "hello@something.com",
            ]
	    ];
    }
    
    protected function bodyCompletedFlow() {
	    
	    return [
		    "tenant" => $this->tenant,
            "title" => "Some Title",
            "applicant-details" => [
	          	"name"	=> "test-user",
	          	"email" 	=> "hello@something.com",
	          	"phone" 	=> "0800008888",
            ],
	    ];
    }

}
