<?php

declare(strict_types=1);

use App\Equifax\BeneficialOwner\Data\BeneficialOwnerData;
use App\Equifax\BeneficialOwner\Requests\BeneficialOwnerFormRequest;
use App\Equifax\BeneficialOwner\SaloonRequests\BeneficialOwnerRequest;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-BeneficialOwner-SaloonRequests');

it('can request for beneficial owner data', function () {
    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-response'),
    ]);

    $formRequest = BeneficialOwnerFormRequest::create('/', 'POST', [
        'acn' => '000425865',
    ]);

    $response = (new BeneficialOwnerRequest(
        BeneficialOwnerData::fromRequest($formRequest),
    ))->send();

    $this->assertTrue($response->ok());
});

it('fails the status if acn is invalid', function () {
    Saloon::fake([
        BeneficialOwnerRequest::class => MockResponse::fixture('equifax/beneficial-owner-invalid-acn-response'),
    ]);

    $formRequest = BeneficialOwnerFormRequest::create('/', 'POST', [
        'acn' => '123456',
    ]);

    $response = (new BeneficialOwnerRequest(
        BeneficialOwnerData::fromRequest($formRequest),
    ))->send();
})->throws(RequestException::class);
