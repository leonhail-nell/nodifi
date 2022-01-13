<?php

namespace App\Nodifi\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\InvalidApplication;
use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\ApplicationReportsResponse;
use App\Nodifi\SimpleKyc\Resources\Response\ApplicationStatusResponse;
use App\Nodifi\SimpleKyc\Resources\Response\ApplicationTreeServicesResponse;
use DateTime;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\ValidationException;
use Zttp\PendingZttpRequest;
use Zttp\ZttpResponse;

class SimpleKycClient implements Client
{
    public const METHOD_POST = 'POST';

    protected string $baseUrl;

    protected string $ocpApimSubscriptionKey;

    protected string $token;

    protected PendingZttpRequest $request;

    protected ?ZttpResponse $response;

    protected MessageBag $errors;

    public function __construct(
        string $baseUrl,
        string $ocpmApiSubscriptionKey,
        string $username,
        string $password
    ) {
        $this->baseUrl = $baseUrl;
        $this->ocpApimSubscriptionKey = $ocpmApiSubscriptionKey;

        $this->init();

        $this->login($username, $password);
    }

    public function login(string $username, string $password): void
    {
        $this->response = $this->request->post($this->url('/login/login'), [
            'username' => $username,
            'password' => $password,
        ]);

        if ($this->hasClientError()) {
            throw LoginFailedException::invalidCredentials(data_get($this->json(), 'message'));
        }

        $this->token = data_get($this->response()->json(), 'token');
    }

    /**
     * @throws \Illumiante\Validate\ValidationException
     */
    public function createApplication(Application $application): Application
    {
        $fields = $this->validate($application->toArray(), [
            'reference_id' => ['required'],
            'bn' => ['required_without:cn'],
            'cn' => ['required_without:bn'],
            'url' => ['sometimes', 'min:10', 'url'],
        ]);

        $this->send(self::METHOD_POST, $this->url('/new-app/new-app'), $fields);

        if ($this->hasClientError()) {
            throw InvalidApplication::validationFailed($this->json());
        }

        return $application->setId(data_get($this->json(), 'id'));
    }

    public function getApplications(DateTime $createdFrom, ?DateTime $createdTo = null)
    {
        if (is_null($createdTo)) {
            $createdTo = $createdFrom;
        }

        return $this->send(self::METHOD_POST, $this->url('/get-apps/get-apps'), [
            'created_from' => $createdFrom->format('Y-m-d'),
            'created_to' => $createdFrom->format('Y-m-d'),
        ])->json();
    }

    public function getApplication(Application $application): array
    {
        return $this->send(self::METHOD_POST, $this->url('/get-full-tree/get-full-tree'), [
            'id' => $application->id,
        ])->json();
    }

    public function getApplicationData(Application $application): array
    {
        return $this->send(self::METHOD_POST, $this->url('/get-data/get-data'), [
            'applicationId' => $application->id,
        ])->json();
    }

    public function getApplicationTreeItem(Application $application, string $service)
    {
    }

    public function getApplicationTreeServices(Application $application): ApplicationTreeServicesResponse
    {
        return new ApplicationTreeServicesResponse(
            $this->send(self::METHOD_POST, $this->url('/get-tree-services/get-tree-services'), [
                'id' => $application->id,
            ])->json()
        );
    }

    public function getAllApplicationReports(Application $application): ApplicationReportsResponse
    {
        return new ApplicationReportsResponse(
            $this->send(self::METHOD_POST, $this->url('/get-all-reports/get-all-reports'), [
                'applicationId' => $application->id,
            ])->json()
        );
    }

    public function getApplicationReport(Application $application, string $hash, string $type)
    {
    }

    public function getApplicationStatus(Application $application): ApplicationStatusResponse
    {
        return  new ApplicationStatusResponse(
            $this->send(self::METHOD_POST, $this->url('/get-status/get-status'), [
                'applicationId' => $application->id,
            ])->json()
        );
    }

    public function updateApplication(Application $application)
    {
    }

    /**
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException
     */
    protected function send(string $method = 'POST', string $url, $fields): self
    {
        $method = strtolower($method);

        /* @var \Zttp\ZttpResponse $this->response */
        $this->response = $this->request->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->{$method}($url, $fields);

        if ($this->response->isServerError()) {
            throw SimpleKycClientException::serverError($this->json(), $this->response->status());
        }

        if ($this->hasClientError()) {
            throw SimpleKycClientException::fromResponse($this->json());
        }

        return $this;
    }

    public function response(): ZttpResponse
    {
        return $this->response;
    }

    public function json(): array
    {
        if (! $this->response()) {
            return json_encode([]);
        }

        return $this->response()->json();
    }

    public function status(): int
    {
        return $this->response->status();
    }

    public function isOk(): bool
    {
        return data_get($this->json(), 'response')
            && $this->response->isOk();
    }

    public function hasClientError(): bool
    {
        if ($this->response->isClientError()) {
            return true;
        }

        // The SimpleKYC API returns errors with a 200 status code
        $code = data_get($this->json(), 'response');

        return $code === false
            || ($code >= 400 && $code < 500);
    }

    public function errors(): MessageBag
    {
        return $this->errors;
    }

    protected function init()
    {
        $this->errors = new MessageBag;

        $this->request = tap(new PendingZttpRequest, function (PendingZttpRequest $request) {
            $request
                ->asFormParams()
                ->accept('application/json')
                ->withHeaders([
                    'User-Agent' => 'PositiveLendingSolutions-Nodifi/1.0.0',
                    'Ocp-Apim-Subscription-Key' => $this->ocpApimSubscriptionKey,
                ]);
        });
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validate(array $fields, array $rules): array
    {
        $this->clearErrors();

        $validator = Validator::make($fields, $rules);

        if ($validator->fails()) {
            $this->errors = $validator->errors();

            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    protected function url(string $path): string
    {
        return vsprintf('%s/%s', [
            $this->baseUrl,
            ltrim($path, '/'),
        ]);
    }

    protected function clearErrors(): void
    {
        $this->errors = new MessageBag;
    }
}
