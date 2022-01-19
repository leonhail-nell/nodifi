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
use DateTime;
use Illuminate\Contracts\Support\MessageBag;
use Zttp\ZttpResponse;

interface Client
{
    /**
     * Create a new application, returning the application ID for subsequent requests.
     */
    public function createApplication(Application $application): Application;

    /**
     * Get all applications created between two dates.
     *
     * If $createdTo is omitted, the $createdFrom value will be used.
     */
    public function getApplications(DateTime $createdFrom, ?DateTime $createdTo = null): GetApplicationsResponse;

    /**
     * Get the status of an existing application.
     */
    public function getApplicationStatus(Application $application): GetApplicationStatusResponse;

    /**
     * Get a specific application (get-full-tree).
     */
    public function getApplication(Application $application): GetApplicationResponse;

    /**
     * Get a specific application (get-data).
     */
    public function getApplicationData(Application $application): GetApplicationDataResponse;

    /**
     * Get all available reports for the given application.
     */
    public function getApplicationReports(Application $application): GetApplicationReportsResponse;

    /**
     * Get a specific application report.
     */
    public function getApplicationReport(Application $application, string $hash, ?ApplicationReportType $type = null): GetApplicationReportResponse;

    /**
     * Get all services available for a given application.
     */
    public function getApplicationTreeServices(Application $application): GetApplicationTreeServicesResponse;

    /**
     * Get a specific service from the application data tree.
     */
    public function getApplicationTreeService(Application $application, string $service): GetApplicationTreeServiceResponse;

    /**
     * Update an existing application.
     */
    public function updateApplication(Application $application);

    /**
     * Return the full response from the last request.
     */
    public function response(): ?ZttpResponse;

    /**
     * Return the JSON payload from the last recorded response.
     */
    public function json(): array;

    /**
     * Return any validation errors athat were captured before sending the request.
     */
    public function errors(): MessageBag;

    /**
     * Return the status code from the last recorded response.
     */
    public function status(): int;

    /**
     * Determine if the last recorded request was successful.
     */
    public function isOk(): bool;

    /**
     * Determine if the last recorded request resulted in a not found error.
     */
    public function notFound(): bool;

    /**
     * Determine if the last recorded request had a client error.
     */
    public function hasClientError(): bool;

    /**
     * Store a snapshot of the request as fixture data for testing.
     */
    public function snapshot(): self;
}
