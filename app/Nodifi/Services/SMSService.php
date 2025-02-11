<?php

namespace App\Nodifi\Services;

use App\Events\Services\TriggeredService;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Facades\SmsSender;
use App\Nodifi\Service;

class SMSService extends Service
{
    const SENDER = 'Nodifi';

    protected $name = 'send-sms';

    private $applicantName;

    private $applicantPhone;

    private $params;

    private $recordId;

    public function runService()
    {
        $data = $this->data()['data'] ?? null;

        $this->validateRequest($data);

        if ($this->responseStatus != 200) {
            return;
        }

        $this->handleRequest($data);

        // * send sms magic

        $this->params = [
            'sms_text' => "Hi {$this->applicantName},
                                Thank you for your enquiry for finance through Price My Car. 
                                Please click this link to get your quote: xxxxxxxx. 
                                OnlineLoans Team",
            'mobile_number' => $this->applicantPhone,
            'sender_id' => self::SENDER,
        ];

        $response = SmsSender::send($this->params);

        $this->responseData = $response['data'];
        $this->responseStatus = $response['status'];

        event(new TriggeredService('run.send-sms'));
    }

    private function handleRequest($data)
    {
        // * data might coming from application or lead

        if (isset($data['lead-id'])) {
            // * Get Lead records
            $this->recordId = $data['lead-id'];

            /** @var \App\Models\Application\Lead */
            $lead = Lead::findOrFail($data['lead-id']);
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
                'message' => 'The member data is required.',
            ];
        } elseif (! array_key_exists('application-id', $data) && ! array_key_exists('lead-id', $data)) {
            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'The member data.application-id or data.lead-id is required.',
            ];
        }
    }
}
