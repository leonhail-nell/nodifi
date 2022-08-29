<?php

namespace App\Nodifi\Lenders;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\App;
use GuzzleHttp\Client;
use Exception;
use App\Nodifi\Facades\NodifiData;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Lender;
use App\Models\Application\Application;
use App\Http\Helpers\LenderHelpers;
use App\Http\Controllers\EmailController;

abstract class BaseApi
{
    protected Application $application;
    protected ?LenderSubmission $lenderSubmission;

    protected array $enums;

    protected bool $isLocal;

    protected Lender $lender;

    protected string $lenderSlug;

    protected string $loanType;

    /**
     * List of endpoints you want to send a notification.
     */
    protected array $notifyEndpoints = [
        'lenderApplication',
        'lenderApplication?version=v2',
        'get-quote',
        'submit-application',
        'customerApplicationSubmission',
        'getCustomerAccessSeekerEligibility',
    ];

    protected array $payload;

    protected array $quoteResponse;

    protected ?string $url;

    public function __construct(Application $application, string $lenderSlug)
    {
        $this->application = $application;
        $this->lenderSlug = $lenderSlug;

        $this->lender = Lender::fromQuoteAlgorithmSlug($lenderSlug);

        $this->lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug($this->lenderSlug);
        //* Load all the enums
        $this->enums = LenderHelpers::getEnumValues(str_replace(' ', '', $this->lender->name));

        //* API URL
        $this->url = config('services.'.strtolower(str_replace(' ', '-', $this->lender->name)).'.url');

        //* Loan Type
        $this->loanType = strtok(substr($this->lenderSlug, strpos($this->lenderSlug, '-') + 1), '-');

        $this->isLocal = ! NodifiData::isInProduction();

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

    protected function failed(string $reason)
    {
        $this->lenderSubmission->update([
            'status' => LenderSubmissionStatus::lenderSubmissionFailed()->value,
        ]);

        if ($this->application->target->isLender()) {
            $this->application->update([
                'status' => ApplicationStatus::draft()->value,
                'stage' => ApplicationStage::submissionToTargetFailed()->value,
            ]);
        }

        logger('Failed to submit application to lender', [
            'application' => $this->application->guid,
            'lender' => $this->lenderSlug,
            'reason' => $reason,
        ]);
    }

    protected function setDefaultQuoteResponse()
    {
        $this->quoteResponse = [
            'name' => $this->lender->name,
            'logo-class' => $this->lender->logo,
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
        if (app()->environment('dev') && in_array($endpoint, $this->notifyEndpoints)) {
            $nodifiURL = LenderHelpers::getApplicationURL($this->application);

            $emailData = [
                'to' => 'chris.sims@nodifi.com.au',
                'cc' => ['joy.tapar@nodifi.com.au', 'vianca.aquino@nodifi.com.au'],
                'subject' => ucfirst(config('app.env')).' - '.$this->lender->name.' JSON Request',
                'body' =>  ['url'=> $nodifiURL, 'body' =>  $request['body']],
                'template' => 'emails/templates/bits/any',
            ];

            $email = new EmailController((object) $emailData);
            $email->sendMail();
        }

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (Exception $exception) {
            if (! app()->isLocal() && in_array($endpoint, $this->notifyEndpoints)) {
                $this->sendNotification($endpoint, $exception, $request);
            }

            Log::error('Unable to submit to lender', [
                'application' => $this->application->id,
                'lender' => $this->lender->name,
                'message' => $exception->getMessage(),
                'payload' => $request['body'],
            ]);

            return [
                'code' => 500,
                'message' => "{$this->lender->name} unable to run. {$exception->getMessage()}",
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
            Log::error('Application ID: '.$this->application->id.' | '.$this->lender->name.' unable to run GET method: '.$exception->getMessage());

            return [
                'code' => 500,
                'message' => $this->lender->name.' unable to run. '.$exception->getMessage(),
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

    protected function saveResponse(array $response, string $responseId)
    {
        if (! empty($response)) {
            $this->lenderSubmission->update([
                'status' => LenderSubmissionStatus::lenderSubmissionSuccessful()->value,
                'external_reference' => $responseId,
                'external_data' => $response,
            ]);

            $this->updateApplication();
        } else {
            Log::error('Unable to save external reference and external data', [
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

        LenderHelpers::sendErrorEmailNotif($data, $this->lender->name);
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

    private function updateApplication()
    {
        $fieldsToUpdate = [
            'submitted_to_lender_date' => Date::now()->toDateString(),
        ];

        if ($this->application->target->isLender()) {
            $fieldsToUpdate = array_merge($fieldsToUpdate, [
                'status' => ApplicationStatus::submitted()->value,
                'stage' => ApplicationStage::submittedToLender()->value,
            ]);
        }

        $this->application->update($fieldsToUpdate);
    }
}
