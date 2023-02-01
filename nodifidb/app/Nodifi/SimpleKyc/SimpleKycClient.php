<?php

namespace App\Nodifi\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Enum\ApplicationReportType;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationDataResponse;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReportResponse;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationReportsResponse;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationResponse;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationsResponse;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationStatusResponse;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeServiceResponse;
use App\Nodifi\SimpleKyc\Resources\Response\GetApplicationTreeServicesResponse;
use BadMethodCallException;
use DateTime;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\ValidationException;
use Zttp\PendingZttpRequest;
use Zttp\ZttpResponse;

class SimpleKycClient implements Client
{
    public const METHOD_POST = 'POST';

    public const TOKEN_CACHE_KEY = 'simplekyc::api.token';

    protected const USER_AGENT = 'PositiveLendingSolutions-Nodifi/1.0.0';

    protected string $baseUrl;

    protected string $ocpApimSubscriptionKey;

    protected string $username;

    protected string $password;

    protected PendingZttpRequest $request;

    protected ?ZttpResponse $response;

    protected MessageBag $errors;

    /**
     * How long - in seconds - the token should be kept in our cache before refreshing.
     */
    protected int $tokenTimeout;

    protected bool $retried = false;

    public function __construct(
        string $baseUrl,
        string $ocpmApiSubscriptionKey,
        string $username,
        string $password,
        int $tokenTimeout
    ) {
        $this->baseUrl = $baseUrl;
        $this->ocpApimSubscriptionKey = $ocpmApiSubscriptionKey;
        $this->username = $username;
        $this->password = $password;
        $this->tokenTimeout = $tokenTimeout;

        $this->init();
    }

    public function token(): ?string
    {
        return Cache::get(self::TOKEN_CACHE_KEY);
    }

    /**
     * @throws \Illumiante\Validate\ValidationException
     */
    public function createApplication(Application $application): Application
    {
        $fields = $this->validate($application->toArray(), [
            'reference_id' => ['required'],
            'bn' => ['required_without:cn', 'abn'],
            'cn' => ['required_without:bn', 'acn'],
            'url' => ['sometimes', 'min:10', 'url'],
        ]);

        $this->post('/new-app/new-app', $fields);

        return $application->setId(data_get($this->json(), 'id'));
    }

    public function getApplications(DateTime $createdFrom, ?DateTime $createdTo = null): GetApplicationsResponse
    {
        return GetApplicationsResponse::fromResponse(
            $this->post('/get-apps/get-apps', [
                'created_from' => $createdFrom->format('Y-m-d'),
                'created_to' => ($createdTo ?? $createdFrom)->format('Y-m-d'),
            ])->json()
        );
    }

    public function getApplicationStatus(Application $application): GetApplicationStatusResponse
    {
        return  new GetApplicationStatusResponse(
            $this->post('/get-status/get-status', [
                'applicationId' => $application->applicationId,
            ])->json()
        );
    }

    public function getApplication(Application $application): GetApplicationResponse
    {
        return new GetApplicationResponse(
            $this->post('/get-full-tree/get-full-tree', [
                'id' => $application->applicationId,
            ])->json()
        );
    }

    public function getApplicationData(Application $application): GetApplicationDataResponse
    {
        return new GetApplicationDataResponse(
            $this->post('/get-data/get-data', [
                'applicationId' => $application->applicationId,
            ])->json()
        );
    }

    public function getApplicationReports(Application $application): GetApplicationReportsResponse
    {
        return new GetApplicationReportsResponse(
            $this->post('/get-all-reports/get-all-reports', [
                'applicationId' => $application->applicationId,
            ])->json()
        );
    }

    public function getApplicationReport(
        Application $application,
        string $hash,
        ?ApplicationReportType $type = null
    ): GetApplicationReportResponse {
        return new GetApplicationReportResponse(
            $this->post('/get-report/get-report', [
                'applicationId' => $application->applicationId,
                'hash' => $hash,
                'type' => ($type ?? ApplicationReportType::url())->value,
            ])->json()
        );
    }

    public function getApplicationTreeServices(Application $application): GetApplicationTreeServicesResponse
    {
        return new GetApplicationTreeServicesResponse(
            $this->post('/get-tree-services/get-tree-services', [
                'id' => $application->applicationId,
            ])->json()
        );
    }

    public function getApplicationTreeService(
        Application $application,
        string $service
    ): GetApplicationTreeServiceResponse {
        return new GetApplicationTreeServiceResponse(
            $this->post('/get-tree-item/get-tree-item', [
                'id' => $application->applicationId,
                'service' => $service,
            ])->json()
        );
    }

    /**
     * @throws \BadMethodCallException
     */
    public function updateApplication(Application $application)
    {
        throw new BadMethodCallException('`updateApplication` is not implemented');
    }

    /**
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException
     */
    protected function post(string $url, array $fields): self
    {
        return $this->send(self::METHOD_POST, $url, $fields);
    }

    /**
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException
     */
    protected function send(string $method = 'POST', ?string $url = null, array $fields = []): self
    {
        $method = strtolower($method);

        /** @var \Zttp\ZttpResponse $this->response */
        $this->response = $this->request->{$method}($this->url($url), $fields);

        if ($this->response->isServerError()) {
            throw SimpleKycClientException::serverError($this->json(), $this->response->status());
        }

        if ($this->isUnauthorised() && ! $this->retried) {
            // Ensure we don't get into a retry loop
            $this->retried = true;

            // The token we had was either invalid or expired
            Cache::forget(self::TOKEN_CACHE_KEY);

            // Reinitialise the client, such that the headers are reset with new token
            $this->init();

            // Retry the request
            return $this->send(...func_get_args());
        }

        if ($this->hasClientError()) {
            throw SimpleKycClientException::fromResponse($this->json());
        }

        // Ensure subsequent requests will be possible
        $this->retried = false;

        return $this;
    }

    public function response(): ZttpResponse
    {
        return $this->response;
    }

    public function json(): array
    {
        if (! $this->response()) {
            return [];
        }

        return $this->response()->json() ?: [];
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

    public function notFound(): bool
    {
        return SimpleKycError::isNotFound($this->json());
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

    public function snapshot(): self
    {
        if (App::isLocal()) {
            $caller = data_get(debug_backtrace(), '1.function');
            $date = Date::now()->format('YmdHis');

            file_put_contents(
                base_path("tests/fixtures/simplekyc-api-{$caller}-{$date}.json"),
                json_encode($this->json(), JSON_PRETTY_PRINT | JSON_HEX_APOS | JSON_HEX_AMP)
            );
        }

        return $this;
    }

    protected function init(): void
    {
        $this->errors = new MessageBag();

        $this->request = tap(new PendingZttpRequest(), function (PendingZttpRequest $request) {
            $request
                ->asFormParams()
                ->accept('application/json')
                ->withHeaders([
                    'User-Agent' => self::USER_AGENT,
                    'Ocp-Apim-Subscription-Key' => $this->ocpApimSubscriptionKey,
                ]);
        });

        $this->login();
    }

    protected function login(): void
    {
        $token = Cache::remember(self::TOKEN_CACHE_KEY, $this->tokenTimeout, function () {
            $response = (new PendingZttpRequest())->accept('application/json')->withHeaders([
                'User-Agent' => self::USER_AGENT,
                'Ocp-Apim-Subscription-Key' => $this->ocpApimSubscriptionKey,
            ])->post($this->url('/login/login'), [
                'username' => $this->username,
                'password' => $this->password,
            ])->json();

            if (SimpleKycError::isUnauthorised($response)) {
                throw SimpleKycClientException::fromResponse($response);
            }

            return data_get($response, 'token');
        });

        $this->request->withHeaders([
            'Authorization' => "Bearer {$token}",
        ]);
    }

    protected function isUnauthorised(): bool
    {
        return SimpleKycError::isUnauthorised($this->json());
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
        $this->errors = new MessageBag();
    }
}
