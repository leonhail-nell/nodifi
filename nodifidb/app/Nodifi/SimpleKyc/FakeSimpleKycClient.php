<?php

namespace App\Nodifi\SimpleKyc;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Enum\ApplicationReportType;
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
use Carbon\CarbonInterface;
use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\MessageBag;
use PHPUnit\Framework\IncompleteTestError;
use Tests\Concerns\HasPayloads;

class FakeSimpleKycClient implements Client
{
    use HasPayloads;
    use Makeable;

    private Response $response;

    private ?string $fixtureName = null;

    public function createApplication(Application $application): Application
    {
        return new Application(
            $this->respond('simplekyc-api-response-createApplication')->json()
        );
    }

    /**
     * @throws BindingResolutionException
     * @throws IncompleteTestError
     */
    public function getApplications(CarbonInterface $createdFrom, ?CarbonInterface $createdTo = null): GetApplicationsResponse
    {
        return GetApplicationsResponse::fromResponse(
            $this->respond('simplekyc-api-response-getApplications')->json()
        );
    }

    public function getApplicationStatus(Application $application): GetApplicationStatusResponse
    {
        return new GetApplicationStatusResponse(
            $this->respond('simplekyc-api-response-getApplicationStatus')->json()
        );
    }

    public function getApplication(Application $application): GetApplicationResponse
    {
        return new GetApplicationResponse(
            $this->respond('simplekyc-api-response-getApplication')->json()
        );
    }

    public function getApplicationData(Application $application): GetApplicationDataResponse
    {
        return new GetApplicationDataResponse(
            $this->respond('simplekyc-api-response-getApplicationData-a-fine-balance')->json()
        );
    }

    public function getApplicationReports(Application $application): GetApplicationReportsResponse
    {
        return new GetApplicationReportsResponse(
            $this->respond('simplekyc-api-response-getAllApplicationReports')->json()
        );
    }

    public function getApplicationReport(
        Application $application,
        string $hash,
        ?ApplicationReportType $type = null
    ): GetApplicationReportResponse {
        return new GetApplicationReportResponse(
            $this->respond('simplekyc-api-response-getApplicationReport')->json()
        );
    }

    public function getApplicationTreeServices(Application $application): GetApplicationTreeServicesResponse
    {
        return new GetApplicationTreeServicesResponse(
            $this->respond('simplekyc-api-response-getApplicationTreeServices')->json()
        );
    }

    public function getApplicationTreeService(
        Application $application,
        string $service
    ): GetApplicationTreeServiceResponse {
        return new GetApplicationTreeServiceResponse(
            $this->respond('simplekyc-api-response-getApplicationTreeService-ubos')->json()
        );
    }

    /**
     * @throws \BadMethodCallException
     */
    public function updateApplication(Application $application)
    {
        throw new BadMethodCallException('`updateApplication` is not implemented');
    }

    public function response(): ?Response
    {
        return $this->response;
    }

    public function json(): array
    {
        return $this->response->json();
    }

    public function errors(): MessageBag
    {
        return new MessageBag();
    }

    public function status(): int
    {
        return $this->response->status();
    }

    public function isOk(): bool
    {
        return $this->response->isOk();
    }

    public function notFound(): bool
    {
        return $this->response->status() === 404;
    }

    public function hasClientError(): bool
    {
        return $this->response->isClientError();
    }

    public function snapshot(): Client
    {
        return $this;
    }

    public function overrideResponse(string $fixtureName): self
    {
        $this->fixtureName = $fixtureName;

        return $this;
    }

    private function respond(string $fixtureName): self
    {
        $this->response = new Response(
            new Psr7Response(200, [], json_encode($this->fixture($this->fixtureName ?: $fixtureName)))
        );

        return $this;
    }
}
