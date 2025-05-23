<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentErrorResponse;
use App\Equifax\Enums\ErrorType;
use Illuminate\Http\Response;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns a default error response for an Invalid Request', function () {
    expect(CompanyFileCurrentErrorResponse::fromXml($this->xmlFixture('equifax/errors/invalid-request')))
        ->title->toBe(ErrorType::InvalidRequest)
        ->message->toBe(ErrorType::InvalidRequest->value)
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});

it('returns an the explicit error message when available in the response', function () {
    expect(CompanyFileCurrentErrorResponse::fromXml($this->xmlFixture('equifax/errors/cfc-failed-to-obtain-asic')))
        ->title->toBe(ErrorType::InvalidRequest)
        ->message->toBe('Failed to obtain ASIC extract')
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});
