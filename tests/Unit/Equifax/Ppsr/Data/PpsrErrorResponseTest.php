<?php

declare(strict_types=1);

use App\Equifax\Enums\ErrorType;
use App\Equifax\Ppsr\Data\PpsrErrorResponse;
use Illuminate\Http\Response;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns pssr error response from a invalid xml response', function () {
    expect(PpsrErrorResponse::fromXml($this->xmlFixture('equifax/errors/ppsr/validation-invalid-request')))
        ->title->toBe(ErrorType::InvalidRequest)
        ->message->toBe("v00001 : A validation rule has failed. # cvc-complex-type.2.4.a: Invalid content was found starting with element 'veda:continueUponVINValidationFailureOrServiceNotAvailable'. One of '{\"http://vedaadvantage.com/veda-ppsr-v0-1-0.xsd\":validateVIN}' is expected.")
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});

it('returns default error from an invalid xml response', function () {
    expect(PpsrErrorResponse::fromXml($this->xmlFixture('equifax/errors/invalid-request')))
        ->title->toBe(ErrorType::InvalidRequest)
        ->message->toBe(ErrorType::InvalidRequest->value)
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});
