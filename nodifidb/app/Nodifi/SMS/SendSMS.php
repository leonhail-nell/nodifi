<?php

namespace App\Nodifi\SMS;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class SendSMS
{
    protected $params;

    protected $apiRoute = 'sms/send';

    const SMS_REQUIRED_FIELDS = [
        'sms_text',
        'mobile_number',
        'sender_id',
    ];

    public function __construct($params)
    {
        $this->params = $params;

        //format the mobile number
        $this->params['mobile_number'] = preg_replace('/[^\d]+/', '', $this->params['mobile_number']);
    }

    public function send()
    {
        //* send sms magic

        $this->validateRequest();

        return $this->sendApiRequest();
    }

    private function validateRequest()
    {
        $requiredFields = self::SMS_REQUIRED_FIELDS;

        foreach ($requiredFields as $field) {
            if (! isset($this->params[$field])) {
                abort(400, "Send SMS failed. SMS data insufficient. (Missing required parameter: $field)");
            }
        }
    }

    private function sendApiRequest()
    {
        $response = $this->post();

        //* Use this for test purposes. This is the sample response from SMS Magic API
        // $response = (object) [
        //     "status" => "submitted",
        //     "message" => "queued",
        //     "id" => "a41e1426-92bc-4bbb-823b-dcd3366f3078"
        // ];

        if ($response->status == 'submitted') {

            return [
                'status' => 200,
                'data' => [
                    'message' => 'Text message has been successfully sent.',
                    'sms-queue-id' => $response->id,
                    'mobile-number' => $this->params['mobile_number'],
                ],
            ];
        } else {
            Log::error('Unable to send sms message for mobiler number '.$this->params['mobile_number'], [$response]);

            return [
                'status' => 400,
                'data' => [
                    'message'   => 'Error. Unable to send message.',
                    'mobile-number' => $this->params['mobile_number'],
                ],
            ];
        }
    }

    private function post()
    {
        $client = new Client();
        $url = config('sms.url').$this->apiRoute;

        Log::debug('API Params ', [$this->params]);

        $response = $client->post($url, [
            'headers' => [
                'cache-control' => 'no-cache',
                'content-type' => 'application/json',
                'apikey' =>  config('sms.api_key'),
            ],
            'json' => $this->params,
        ]);

        $response = json_decode($response->getBody()->getContents());

        Log::debug('SMS send message API response ', [$response]);

        return $response;
    }
}
