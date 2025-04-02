<?php

namespace App\Nodifi\SMS;

use App\SMS\SMS;

class SendSMS
{
    const SMS_REQUIRED_FIELDS = [
        'sms_text',
        'mobile_number',
        'sender_id',
    ];

    protected $params;

    protected $apiRoute = 'sms/send';

    public function __construct(private SMS $sms) {}

    public function send(array $params)
    {
        $this->params = $params;

        $this->params['mobile_number'] = preg_replace('/[^\d]+/', '', $this->params['mobile_number']);

        $this->validateRequest();

        return $this->sms->send(
            to: $params['mobile_number'],
            message: $params['sms_text'],
            sender: $params['sender_id']
        );
    }

    private function validateRequest()
    {
        $requiredFields = self::SMS_REQUIRED_FIELDS;

        foreach ($requiredFields as $field) {
            if (! isset($this->params[$field])) {
                abort(400, "Send SMS failed. SMS data insufficient. (Missing required parameter: {$field})");
            }
        }
    }
}
