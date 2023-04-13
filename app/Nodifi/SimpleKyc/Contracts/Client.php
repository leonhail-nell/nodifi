<?php

namespace App\Nodifi\SimpleKyc\Contracts;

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
use Carbon\CarbonInterface;
use Illuminate\Contracts\Support\MessageBag;
use Illuminate\Http\Client\Response;

interface Client
{
    /**
     * Create a new application within the SKYC platform.
     *
     * You must provide either the abn or acn parameter, or use one of
     * either of the forBusiness or forCompany static constructors.
     */
    public function createApplication(Application $application): Application;

    /**
     * Find all applications that were created between the given dates.
     *
     * When the $createdTo argument is omitted, the $createdFrom value will be used.
     */
    public function getApplications(CarbonInterface $createdFrom, ?CarbonInterface $createdTo = null): GetApplicationsResponse;

    /**
     * Check on the lookup status before proceeding with additional processing.
     *
     * As SKYC aggregates data from multiple third party sources, additional
     * information will not be immediately available for extra processing.
     */
    public function getApplicationStatus(Application $application): GetApplicationStatusResponse;

    /**
     * Fetch the data for a specific application from a createApplication request.
     */
    public function getApplication(Application $application): GetApplicationResponse;

    /**
     * Fetch a more comprehensive dataset for a specific application from a createApplication request.
     */
    public function getApplicationData(Application $application): GetApplicationDataResponse;

    /**
     * Fetch all reports available for the given application.
     */
    public function getApplicationReports(Application $application): GetApplicationReportsResponse;

    /**
     * Fetch the specific report for the given application.
     *
     * The $hash parameter is obtained from the response of a getApplicationReports request.
     */
    public function getApplicationReport(
        Application $application,
        string $hash,
        ?ApplicationReportType $type = null
    ): GetApplicationReportResponse;

    /**
     * List all of the services associated with the given application.
     */
    public function getApplicationTreeServices(Application $application): GetApplicationTreeServicesResponse;

    /**
     * Fetch the data tree for a service service returned from a getApplicationTreeServices request.
     */
    public function getApplicationTreeService(
        Application $application,
        string $service
    ): GetApplicationTreeServiceResponse;

    /**
     * Update an existing application.
     */
    public function updateApplication(Application $application);

    /**
     * Return the full response from the previous request.
     */
    public function response(): ?Response;

    /**
     * Return the JSON payload from the previous request.
     */
    public function json(): array;

    /**
     * Return any validation errors athat were captured before sending the request.
     */
    public function errors(): MessageBag;

    /**
     * Return the status code from the previous request.
     */
    public function status(): int;

    /**
     * Determine if the last recorded request was successful.
     */
    public function isOk(): bool;

    /**
     * Determine if the previous request resulted in a not found error.
     */
    public function notFound(): bool;

    /**
     * Determine if the previous request resulted in a client error.
     */
    public function hasClientError(): bool;

    /**
     * Store a snapshot of the request as fixture data for testing.
     */
    public function snapshot(): self;
}
