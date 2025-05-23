<?php

declare(strict_types=1);

use App\Equifax\BeneficialOwner\Data\BeneficialOwnerErrorResponse;
use App\Equifax\Enums\ErrorType;
use Illuminate\Http\Response;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns an authorisation error response when in beneficial owner response', function () {
    expect(BeneficialOwnerErrorResponse::fromXml($this->xmlFixture('equifax/errors/invalid-request')))
        ->title->toBe(ErrorType::Unauthorized)
        ->message->toBe('Authentication Failed')
        ->code->toBe(Response::HTTP_UNAUTHORIZED);
});
