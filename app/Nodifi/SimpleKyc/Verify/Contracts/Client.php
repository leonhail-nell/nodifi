<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Contracts;

use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Nodifi\Enum\Kyc\SimpleKyc\ApplicationResponseType;
use App\Nodifi\Enum\Kyc\SimpleKyc\ReportType;
use App\Nodifi\SimpleKyc\Verify\Resources\CreateApplicationApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetAllReportsResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetApplicationDataApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetReportResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\SearchApiResponse;

/**
 * Client for the Simple KYC Verify API.
 */
interface Client
{
    /**
     * Set the credentials used to make the request to Simple KYC. The owner
     * of the credentials will be billed for the request.
     *
     * @param  \App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc  $credentials  The credentials object, likely obtained from a `Connector` in the Nodifi platform.
     */
    public function setCredentials(SimpleKyc $credentials): self;

    /**
     * Searches the Simple KYC business database and returns relevant matches.
     *
     * @param  string  $searchTerm  a partial ABN, ACN, or Company Name.
     *
     * @throws \App\Nodifi\SimpleKyc\Exceptions\LoginFailedException When the client fails to authenticate.
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException When the request fails.
     */
    public function search(string $searchTerm): SearchApiResponse;

    /**
     * Creates an application for business data with Simple KYC.
     *
     * @param  string  $abn  A valid ABN.
     * @param  string  $acn  A valid ACN.
     *
     * @throws \App\Nodifi\SimpleKyc\Exceptions\LoginFailedException When the client fails to authenticate.
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException When the request fails.
     */
    public function createApplication(
        string $abn,
        string $acn,
        ApplicationResponseType $type = ApplicationResponseType::Verbose,
        ?string $pcn = null,
    ): CreateApplicationApiResponse;

    /**
     * Retrieves an application for business data with Simple KYC.
     *
     * @param  string  $applicationId  The ID of an application created using `createApplication()`.
     *
     * @throws \App\Nodifi\SimpleKyc\Exceptions\LoginFailedException When the client fails to authenticate.
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException When the request fails.
     */
    public function getApplicationData(string $applicationId): GetApplicationDataApiResponse;

    /**
     * Retrieves all available reports for the given application from Simple KYC.
     *
     * @param  string  $applicationId  The ID of an application created using `createApplication()`.
     *
     * @throws \App\Nodifi\SimpleKyc\Exceptions\LoginFailedException When the client fails to authenticate.
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException When the request fails.
     */
    public function getAllReports(string $applicationId): GetAllReportsResponse;

    /**
     * Retrieves a specific report from Simple KYC.
     *
     * @throws \App\Nodifi\SimpleKyc\Exceptions\LoginFailedException When the client fails to authenticate.
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException When the request fails.
     */
    public function getReport(string $applicationId, string $hash, ReportType $type): GetReportResponse;

    /**
     * Checks if the client can log in to the API using the current
     * credentials.
     *
     * @return bool If the client can log in to the API using the current credentials.
     */
    public function test(): bool;
}
