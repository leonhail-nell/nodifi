<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

use App\Events\Services\TriggeredService;
use App\Models\Application\Application;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

use App\Models\Application\Lead;

class SMSService extends Service
{
    protected $name  = 'send-sms';

    protected $apiRoute = 'sms/send';

    private $applicantName, $applicantPhone;

    const SEND_ID = 'Nodifi';

    protected function runService()
    {
        $data = $this->data()['data'] ?? null;

        $this->validateRequest($data);

        if ($this->responseStatus != 200) return;    

        $this->handleRequest($data);
       
        //* send sms magic

        $this->params = [
            'sms_text'      =>  "Hi {$this->applicantName},
                                Thank you for your enquiry for finance through Price My Car. 
                                Please click this link to get your quote: xxxxxxxx. 
                                OnlineLoans Team",
            'mobile_number' =>  $this->applicantPhone,
            'sender_id'     =>  self::SEND_ID
        ];

        $response = $this->sendApiRequest();

        $this->responseData   = $response['data'];
        $this->responseStatus = $response['status'];

        event(new TriggeredService('run.send-sms'));
       
    }

    private function handleRequest($data)
    {
        //* data might coming from application or lead

        if (isset($data['lead-id'])) {

            //* Get Lead records
            $this->recordId = $data['lead-id'];
            $lead = Lead::find($data['lead-id']);
            $this->applicantName = $lead->person_1_first_name;
            $this->applicantPhone = $lead->person_1_mobile;

        } else {

            if (isset($data['application-id'])) {

                $this->recordId = $data['application-id'];

                // * or Get People record
                $application = Application::find($data['application-id']);
                $primaryPerson = $application->getPrimaryPerson();

                $this->applicantName = $primaryPerson->first_name;
                $this->applicantPhone = $primaryPerson->mobile_phone;
            }
        }
    }

    private function validateRequest($data)
    {
        if (is_null($data)) {

            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'The member data is required.'
            ];

        } else if (!array_key_exists('application-id', $data) && !array_key_exists('lead-id', $data))
        {
            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'The member data.application-id or data.lead-id is required.'
            ];
        }
    }


    private function sendApiRequest()
    {
        $response = $this->post();

        // $response = (object) [
        //     "status" => "submitted",
        //     "message" => "queued",
        //     "id" => "a41e1426-92bc-4bbb-823b-dcd3366f3078"
        // ];

        if ($response->status == 'submitted') {

            return [
                'status' => 200,
                'data' => [
                    'message' => "Text message has been successfully sent.",
                    'record-id' => $this->recordId,
                    'sms-queue-id' => $response->id,
                ],
            ];

        } else {

            return [
                'status' => 400,
                'data' => [
                    'message'   => 'Error. Unable to send message.',
                    'record-id' => $this->recordId
                ],
            ];
        }

    }

    private function post()
    {
        $client = new Client();
        $url    = config('sms.url') . $this->apiRoute;

        Log::debug("API Params " , array($this->params) );

        $response = $client->post($url, [
            'headers' => [
                'cache-control' => 'no-cache',
                'content-type' => 'application/json',
                'apikey' =>  config('sms.api_key')
            ],
            'json' => $this->params,
        ]);

        $response = json_decode($response->getBody()->getContents());

        Log::debug('SMS send message API response ' , array($response) );

        return $response;
    }
}