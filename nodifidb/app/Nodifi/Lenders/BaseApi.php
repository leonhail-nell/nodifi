<?php

namespace App\Nodifi\Lenders;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

abstract class BaseApi
{
    public Application $application;
    public $payload;

    //* list of endpoints you want to send a notification
    protected $notifEndpoints = [
        'lenderApplication',
        'lenderApplication?version=v2',
        'get-quote',
        'submit-application',
        'customerApplicationSubmission',
        'getCustomerAccessSeekerEligibility',
    ];

    public function __construct(Application $application, string $lenderSlug)
    {
        $this->application = $application;
        $this->lenderSlug = $lenderSlug;

        $this->lenderName = LenderHelpers::getLender('name', $this->lenderSlug);
        $this->logo = LenderHelpers::getLender('logo', $this->lenderSlug);

        //* Load all the enums
        $this->enums = LenderHelpers::getEnumValues(str_replace(' ', '', $this->lenderName));

        //* API URL
        $this->url = config('services.'.strtolower(str_replace(' ', '-', $this->lenderName)).'.url');

        //* Loan Type
        $this->loanType = strtok(substr($this->lenderSlug, strpos($this->lenderSlug, '-') + 1), '-');

        //* If not production
        $this->isLocal = config('app.env') != 'production' ? true : false;

        //* Set the Default Quote Response
        $this->setDefaultQuoteResponse();
    }

    protected function data()
    {
        return $this->application;
    }

    abstract protected function runLender();

    abstract protected function setRequest();

    abstract protected function setPayload();

    protected function setDefaultQuoteResponse()
    {
        $this->quoteResponse = [
            'name' => $this->lenderName,
            'logo-class' => $this->logo,
            'supporting-docs' => [
                'Please check with lender.',
        ],
            'quotable' => 'No',
            'actual-payment' => [],
            'variables' => [],
        ];
    }

    public function run()
    {
        return $this->runLender();
    }

    protected function post($request, $endpoint)
    {
        $client = App::make(Client::class);
        $url = $this->url.'/'.$endpoint;

        // * email sent to chris
        if (config('app.env') == 'dev' && in_array($endpoint, $this->notifEndpoints)) {
            $nodifiURL = LenderHelpers::getApplicationURL($this->application);

            $emailData = [
                'to' => 'chris.sims@nodifi.com.au',
                'cc' => ['joy.tapar@nodifi.com.au', 'vianca.aquino@nodifi.com.au'],
                'subject' => ucfirst(config('app.env')).' - '.$this->lenderName.' JSON Request',
                'body' =>  ['url'=> $nodifiURL, 'body' =>  $request['body']],
                'template' => 'emails/templates/bits/any',
            ];

            $email = new EmailController((object) $emailData);
            $email->sendMail();
        }

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            if (config('app.env') != 'local' && in_array($endpoint, $this->notifEndpoints)) {
                $this->sendNotification($endpoint, $exception, $request);
            }

            Log::error('Application ID: '.$this->application->id.' | '.$this->lenderName.' unable to run POST method: '.$exception->getMessage().' | Payload : '.$request['body']);

            return [
                'code' => 500,
                'message' => $this->lenderName.' unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    protected function get($request, $endpoint)
    {
        $client = new Client();
        $url = $this->url.'/'.$endpoint;

        try {
            $response = $client->request('GET', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (\Exception $exception) {
            Log::error('Application ID: '.$this->application->id.' | '.$this->lenderName.' unable to run GET method: '.$exception->getMessage());

            return [
                'code' => 500,
                'message' => $this->lenderName.' unable to run. '.$exception->getMessage(),
            ];
        }

        return $response;
    }

    protected function validate($payload, $path)
    {
        $fields = include base_path($path);
        $rules = [];

        $validatablePayload = [];
        array_walk_recursive($payload, function ($val, $key) use (&$validatablePayload) {
            $validatablePayload[$key] = $val;
        });

        foreach ($fields as $fieldName => $field) {
            $rules[$fieldName] = $field['rules'];
        }

        return Validator::make($validatablePayload, $rules);
    }

    protected function saveReferenceId($responseId)
    {
        if (! empty($responseId)) {
            $LenderSubmission = new LenderSubmission;
            $lender = LenderQuoteAlgorithm::slug($this->lenderSlug)->lender;
            $LenderSubmission->application()->associate($this->application);
            $LenderSubmission->lender()->associate($lender);
            $LenderSubmission->active = 1;
            $LenderSubmission->external_reference = $responseId ?? null;
            $LenderSubmission->save();
        } else {
            Log::error('Unable to save external reference ID', [
                'lender' => $this->lenderSlug,
                'application' => $this->application->id,
              ]);
        }
    }

    private function sendNotification($endpoint, $exception, $request)
    {
        $data = [
            'application' => $this->application,
            'api-endpoint' => $endpoint,
            'error-message' => $exception->getMessage(),
            'request-payload' => $request['body'],
        ];

        LenderHelpers::sendErrorEmailNotif($data, $this->lenderName);
    }

    public function commit($commitments, $slug)
    {
        if (! is_null($commitments)) {
            foreach ($commitments as $key => $commitment) {
                $terms = $commitment->terms;

                foreach ($terms as $key => $term) {
                    if ($term->slug == $slug) {
                        return true;
                    }
                }
            }
        }

        return false;
    }
}
