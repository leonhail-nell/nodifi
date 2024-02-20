<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify;

use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Nodifi\Enum\Kyc\SimpleKyc\ApplicationResponseType;
use App\Nodifi\Enum\Kyc\SimpleKyc\ReportType;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use App\Nodifi\SimpleKyc\Verify\Requests\Connector;
use App\Nodifi\SimpleKyc\Verify\Requests\CreateApplication as CreateApplicationRequest;
use App\Nodifi\SimpleKyc\Verify\Requests\GetAllReports;
use App\Nodifi\SimpleKyc\Verify\Requests\GetApplicationData;
use App\Nodifi\SimpleKyc\Verify\Requests\GetReport;
use App\Nodifi\SimpleKyc\Verify\Requests\Login as LoginRequest;
use App\Nodifi\SimpleKyc\Verify\Requests\Request;
use App\Nodifi\SimpleKyc\Verify\Requests\Search as SearchRequest;
use App\Nodifi\SimpleKyc\Verify\Resources\CreateApplicationApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetAllReportsResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetApplicationDataApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetReportResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\SearchApiResponse;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Http\Response;
use Saloon\Contracts\Response as SaloonResponse;

class SimpleKycVerifyClient implements Client
{
    private Connector $connector;

    public function __construct(
        private Repository $cache,
        string $baseUrl,
        string $subscriptionKey,
        private string $username,
        private string $password,
        private int $tokenTimeout,
    ) {
        $this->connector = Connector::make(
            $baseUrl,
            $subscriptionKey
        );
    }

    public function setCredentials(SimpleKyc $credentials): self
    {
        $this->username = $credentials->username;
        $this->password = $credentials->password;
        $this->connector->setSubscriptionKey($credentials->subscriptionKey);

        return $this;
    }

    public function search(string $searchTerm): SearchApiResponse
    {
        return $this->request(
            SearchRequest::make($searchTerm)->setToken($this->token())
        )->dto();
    }

    public function createApplication(
        string $abn,
        string $acn,
        ApplicationResponseType $type = ApplicationResponseType::Simple,
        ?string $pcn = null,
    ): CreateApplicationApiResponse {
        return $this->request(
            CreateApplicationRequest::make($abn, $acn, $type, $pcn)->setToken($this->token())
        )->dto();
    }

    public function getApplicationData(string $applicationId): GetApplicationDataApiResponse
    {
        return $this->request(
            GetApplicationData::make($applicationId)->setToken($this->token())
        )->dto();
    }

    public function getAllReports(string $applicationId): GetAllReportsResponse
    {
        return $this->request(
            GetAllReports::make($applicationId)->setToken($this->token())
        )->dto();
    }

    public function getReport(string $applicationId, string $hash, ReportType $type): GetReportResponse
    {
        return $this->request(
            GetReport::make($applicationId, $hash, $type)->setToken($this->token())
        )->dto();
    }

    public function test(): bool
    {
        $response = LoginRequest::make($this->username, $this->password)
            ->setConnector($this->connector)
            ->send();

        return $response->successful()
            && ! $this->responseIsClientError(data_get($response->json(), 'response'));
    }

    private function token(): string
    {
        return $this->cache->remember(
            $this->cacheKey(),
            $this->tokenTimeout,
            function () {
                return $this->request(
                    LoginRequest::make($this->username, $this->password),
                    false
                )->dto()->token;
            }
        );
    }

    private function request(Request $request, bool $retryRequest = true): SaloonResponse
    {
        $response = $request
            ->setConnector($this->connector)
            ->send();

        if ($response->serverError()) {
            throw SimpleKycClientException::serverError($response->json(), $response->status());
        }

        if ($response->status() === Response::HTTP_UNAUTHORIZED && $retryRequest) {
            $this->cache->forget($this->cacheKey());

            $request->setToken($this->token());

            return $this->request($request, false);
        }

        // Sometimes a response will return a 200 status code with a
        // 'response' of 4xx, so we check for that here too.
        if ($response->clientError() || $this->responseIsClientError(data_get($response->json(), 'response'))) {
            throw SimpleKycClientException::fromResponse($response->json());
        }

        return $response;
    }

    private function cacheKey(): string
    {
        return sprintf('simplekyc.verify_api.%s.token', $this->username);
    }

    private function responseIsClientError($value): bool
    {
        if (is_bool($value)) {
            return ! $value;
        }

        if (is_int($value)) {
            return $value < 500 && $value >= 400;
        }

        return false;
    }
}
