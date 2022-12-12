<?php

namespace App\Nodifi\Lenders;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Facades\NodifiData;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

abstract class BaseApi
{
    public string $endpoint;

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
        'applications/consumer',
    ];

    protected array $payload;

    protected array $quoteResponse;

    protected ?string $url;

    private ?string $traceId;

    public function __construct(Application $application, string $lenderSlug)
    {
        $this->application = $application;
        $this->lenderSlug = $lenderSlug;

        $this->lender = Lender::fromQuoteAlgorithmSlug($lenderSlug);

        $this->traceId = request()->header('X-Request-ID');

        $this->lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug($this->lenderSlug);
        //* Load all the enums
        $this->enums = LenderHelpers::getEnumValues(str_replace(' ', '', $this->lender->name));

        $this->setApiUrl();

        //* Loan Type
        $this->loanType = strtok(substr($this->lenderSlug, strpos($this->lenderSlug, '-') + 1), '-');

        $this->isLocal = ! NodifiData::isInProduction();

        //* Set the Default Quote Response
        $this->setDefaultQuoteResponse();

        //* Set prefix for target field
        $this->prefix = $this->application->targetField();
    }

    protected function data()
    {
        return $this->application;
    }

    abstract protected function runLender();

    abstract protected function setRequest();

    abstract protected function setPayload();

    protected function failed(string $reason, Exception $exception = null): void
    {
        $externalData = $this->lenderSubmission->external_data;

        if ($this->lenderSlug == 'api-personal-society-one') {
            $externalData['message'] = 'Applicant does not meet lending criteria, please find an alternate lender';
        }

        $this->lenderSubmission->update([
            'status' => LenderSubmissionStatus::lenderSubmissionFailed(),
            'external_data' => $externalData,
        ]);

        if ($this->application->target->isLender()) {
            $this->application->update([
                'status' => ApplicationStatus::draft(),
                'stage' => ApplicationStage::submissionToTargetFailed(),
            ]);
        }

        $this->sendNotification($this->endpoint, $reason);

        Log::error('Failed to submit application to lender', [
            'trace-id' => $this->traceId,
            'application' => $this->application->guid,
            'lender-slug' => $this->lenderSlug,
            'reason' => $reason,
            'stacktrace' => optional($exception)->getTrace(),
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

    /**
     * @throws \RuntimeException
     */
    protected function setApiUrl(): void
    {
        if (blank($this->url = Config::get('services.'.strtolower(str_replace(' ', '-', $this->lender->name)).'.url'))) {
            $this->failed('API URL is not yet configured.');

            throw new RuntimeException(
                "Failed to submit application {$this->application->guid} to lender {$this->lenderSlug}. Reason: `API URL is not yet configured`."
            );
        }
    }

    protected function post($request, $endpoint)
    {
        $client = App::make(Client::class);
        $url = $this->url.'/'.$endpoint;

        if (! app()->isLocal() && in_array($endpoint, $this->notifyEndpoints)) {
            $nodifiURL = LenderHelpers::getApplicationURL($this->application);

            $emailData = [
                'to' => array_merge(config('mail.to.web_dev_support.address'), config('mail.to.product_owner.address')),
                'subject' => ucfirst(config('app.env')).' - Lender Submission JSON Request',
                'body' => ['url' => $nodifiURL, 'body' => 'Trace ID: '.$this->traceId],
                'template' => 'emails/templates/bits/any',
            ];

            $email = new EmailController((object) $emailData);
            $email->sendMail();
        }

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();

            Log::info('Submit to lender with trace id:'.$this->traceId, [
                'application' => $this->application->id,
                'lender-slug' => $this->lenderSlug,
            ]);

            Storage::put(
                'traces/'.$this->traceId,
                Crypt::encryptString(json_encode(['request' => $request['body'], 'response' => $response]))
            );
        } catch (Exception $exception) {
            $this->lenderSubmission->update([
                'external_data' => [
                    'errors' => $exception->getMessage(),
                ],
            ]);

            Storage::put(
                'traces/'.$this->traceId,
                Crypt::encryptString(json_encode($request['body']))
            );
            $this->sendNotification($endpoint, $exception->getMessage(), $request);

            Log::error('Unable to submit to lender with trace id:'.$this->traceId, [
                'application' => $this->application->id,
                'lender-slug' => $this->lenderSlug,
                'message' => $exception->getMessage(),
            ]);

            return  [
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
        } catch (Exception $exception) {
            Log::error('Application ID: '.$this->application->id.' | Unable to run GET method: '.$exception->getMessage(),
            ['lender-slug' => $this->lenderSlug]);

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
                'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
                'external_reference' => $responseId,
                'external_data' => $response,
            ]);

            $this->updateApplication();
        } else {
            Log::error('Unable to save external reference and external data', [
                'trace-id' => $this->traceId,
                'lender' => $this->lenderSlug,
                'application' => $this->application->id,
              ]);
        }
    }

    private function sendNotification(string $endpoint, string $message, array $request = []): void
    {
        if (blank($message) || $message == 'null') {
            return;
        }

        $data = [
            'application' => $this->application,
            'api-endpoint' => $endpoint,
            'error-message' => $message,
            'trace-id' => $this->traceId,
        ];

        LenderHelpers::sendErrorEmailNotif($data, $this->lenderSlug);
    }

    protected function commit(Application $application, string $termGroupSlug, array $termSlugs): array
    {
        $committedTermSlugs = $application->getCommittedTermsFromGroupSlug($termGroupSlug);

        return LenderHelpers::getCommitmentTerms($committedTermSlugs, $termSlugs);
    }

    private function updateApplication()
    {
        $this->application->update(collect([
            'submitted_to_lender_date' => Date::now(),
        ])->when($this->application->target->isLender(), fn (Arrayable $fields) => $fields->merge([
            'status' => ApplicationStatus::submitted(),
            'stage' => ApplicationStage::submittedToLender(),
        ]))->toArray());
    }
}
