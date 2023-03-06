<?php

namespace App\Lenders;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Encryption\Encrypter;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Facades\NodifiData;
use App\User;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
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

    protected ?User $authenticatedUser;

    protected array $request = [];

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

    protected array $payload = [];

    protected array $quoteResponse;

    protected ?string $url;

    protected Encrypter $encrypter;

    protected string $traceId;

    public function __construct(Application $application, string $lenderSlug, ?Encrypter $encrypter = null, ?User $authenticatedUser = null)
    {
        $this->application = $application;
        $this->lenderSlug = $lenderSlug;
        $this->encrypter = $encrypter ?: App::make(Encrypter::class);
        $this->traceId = request()->header('X-Request-ID', (string) Str::uuid());

        $this->lender = Lender::fromQuoteAlgorithmSlug($lenderSlug);

        $this->lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug($this->lenderSlug);
        //* Load all the enums
        $this->loadRelatedEnums();

        $this->setApiUrl();

        //* Loan Type
        $this->loanType = strtok(substr($this->lenderSlug, strpos($this->lenderSlug, '-') + 1), '-');

        $this->isLocal = ! NodifiData::isInProduction();

        //* Set the Default Quote Response
        $this->setDefaultQuoteResponse();

        //* Set prefix for target field
        $this->prefix = $this->application->targetField();

        $this->authenticatedUser = $authenticatedUser;
    }

    protected function data()
    {
        return $this->application;
    }

    abstract protected function runLender();

    abstract protected function setRequest();

    abstract protected function setPayload();

    protected function failed(string $reason, array $context = []): void
    {
        $externalData = $this->lenderSubmission->external_data ?? [];

        if ($this->lenderSlug == 'api-personal-society-one') {
            $externalData['message'] = 'Applicant does not meet lending criteria, please find an alternate lender';
        }

        if (! empty($this->lenderSubmission)) {
            $this->lenderSubmission->update([
                'status' => LenderSubmissionStatus::lenderSubmissionFailed(),
                'external_data' => $externalData,
            ]);

            if ($this->application->target?->equals(ApplicationTarget::lender()) ?: false) {
                $this->application->update([
                    'status' => ApplicationStatus::draft(),
                    'stage' => ApplicationStage::submissionToTargetFailed(),
                ]);
            }

            $this->sendNotification($this->endpoint, $reason);
        }

        if (! empty($this->payload)) {
            $this->saveLenderData('request', $this->encrypter->encryptString(json_encode($this->payload)));
        }

        Log::error('Failed to submit application to lender', array_merge([
            'application' => $this->application->guid,
            'lender' => $this->lenderSlug,
            'reason' => $reason,
        ], $context));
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

    private function saveLenderData(string $direction, string $data): void
    {
        try {
            Storage::put(
                "traces/{$this->traceId}-{$direction}",
                $this->encrypter->encryptString(
                    $data
                )
            );
        } catch(Exception $e) {
            // We want to log but not stop processing
            Log::error($e->getMessage());
        }
    }

    protected function post($request, $endpoint)
    {
        $client = App::make(Client::class);
        $url = "{$this->url}/{$endpoint}";

        $this->saveLenderData('request',
            json_encode($request['json'] ?? $request['form_params'] ?? null)
        );

        try {
            $response = $client->request('POST', $url, $request);
            $response = $response->getBody()->getContents();

            $this->saveLenderData('response', $response);

            Log::info('Lender POST request succeeded.', [
                'application' => $this->application->guid,
                'lender' => $this->lenderSlug,
            ]);
        } catch (ClientException $exception) {
            $this->lenderSubmission->update([
                'external_data' => [
                    'errors' => $exception->getMessage(),
                ],
            ]);

            if ($exception instanceof ClientException) {
                /**
                 * @psalm-var ClientException $exception
                 */
                $this->saveLenderData('response', (string) $exception->getResponse()->getBody());
            }

            $this->sendNotification($endpoint, $exception->getMessage());

            Log::error('Lender POST request failed.', [
                'application' => $this->application->guid,
                'lender' => $this->lenderSlug,
                'error' => $exception->getMessage(),
            ]);

            return [
                'code' => 500,
                'message' => "{$this->lenderSlug} request failed. {$exception->getMessage()}",
            ];
        }

        return $response;
    }

    protected function get($request, $endpoint)
    {
        $client = App::make(Client::class);
        $url = $this->url.'/'.$endpoint;

        try {
            $response = $client->request('GET', $url, $request);
            $response = $response->getBody()->getContents();
        } catch (Exception $exception) {
            $this->failed('Lender GET request has failed.', [
                'error' => $exception->getMessage(),
            ]);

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

    protected function saveResponse(array $response, string $responseId): void
    {
        if (! empty($response)) {
            $this->lenderSubmission->update([
                'status' => LenderSubmissionStatus::lenderSubmissionSuccessful(),
                'external_reference' => $responseId,
                'external_data' => $response,
            ]);

            $this->updateApplication();

            return;
        }

        Log::error('Unable to save external reference and external data. Lender response was empty.', [
            'application' => $this->application->guid,
            'lender' => $this->lenderSlug,
        ]);
    }

    private function sendNotification(string $endpoint, string $message): void
    {
        if (App::isLocal()) {
            return;
        }

        if (blank($message) || $message == 'null') {
            return;
        }

        LenderHelpers::sendErrorEmailNotif([
            'application' => $this->application,
            'api-endpoint' => $endpoint,
            'error-message' => $message,
            'trace' => $this->traceId,
        ], $this->lenderSlug);
    }

    protected function commit(Application $application, string $termGroupSlug, array $termSlugs): array
    {
        $committedTermSlugs = $application->getCommittedTermsFromGroupSlug($termGroupSlug);

        return LenderHelpers::getCommitmentTerms($committedTermSlugs, $termSlugs);
    }

    private function updateApplication()
    {
        $this->application->update(
            collect([
                'submitted_to_lender_date' => Date::now(),
            ])
            ->when(
                $this->application->target?->equals(ApplicationTarget::lender()) ?: false,
                fn (Collection $fields) => $fields->merge([
                    'status' => ApplicationStatus::submitted(),
                    'stage' => ApplicationStage::submittedToLender(),
                ])
            )->toArray()
        );
    }

    protected function loadRelatedEnums(): void
    {
        $this->enums = LenderHelpers::getEnumValues(str_replace(' ', '', $this->lender->name));
    }
}
