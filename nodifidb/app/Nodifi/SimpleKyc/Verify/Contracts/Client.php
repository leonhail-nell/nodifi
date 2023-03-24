<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Contracts;

use App\Nodifi\SimpleKyc\Verify\Resources\CreateApplicationApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\GetApplicationDataApiResponse;
use App\Nodifi\SimpleKyc\Verify\Resources\SearchApiResponse;

/**
 * Client for the Simple KYC Verify API.
 */
interface Client
{
    /**
     * Searches the Simple KYC business database and returns relevant matches.
     *
     * @param  string  $searchTerm a partial ABN, ACN, or Company Name.
     *
     * @throws \App\Nodifi\SimpleKyc\Exceptions\LoginFailedException When the client fails to authenticate.
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException When the request fails.
     */
    public function search(string $searchTerm): SearchApiResponse;

    /**
     * Creates an application for business data with Simple KYC.
     *
     * @param  string  $abn A valid ABN.
     * @param  string  $acn A valid ACN.
     *
     * @throws \App\Nodifi\SimpleKyc\Exceptions\LoginFailedException When the client fails to authenticate.
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException When the request fails.
     */
    public function createApplication(string $abn, string $acn): CreateApplicationApiResponse;

    /**
     * Retrieves an application for business data with Simple KYC.
     *
     * @param  string  $applicationId The ID of an application created using `createApplication()`.
     *
     * @throws \App\Nodifi\SimpleKyc\Exceptions\LoginFailedException When the client fails to authenticate.
     * @throws \App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException When the request fails.
     */
    public function getApplicationData(string $applicationId): GetApplicationDataApiResponse;
}
