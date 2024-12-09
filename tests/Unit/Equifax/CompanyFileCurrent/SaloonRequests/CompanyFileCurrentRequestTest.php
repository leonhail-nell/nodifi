<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use App\Equifax\CompanyFileCurrent\SaloonRequests\CompanyFileCurrentRequest;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent-SaloonRequests');

it('can request for company file current data', function () {
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture('equifax/company-file-current-response'),
    ]);

    $formRequest = CompanyFileCurrentFormRequest::create('/', 'POST', [
        'acn' => '600819609',
    ]);

    $response = (new CompanyFileCurrentRequest(
        CompanyFileCurrentData::fromRequest($formRequest),
    ))->send();

    $this->assertTrue($response->ok());
});

it('fails the status if acn is invalid', function () {
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture('equifax/company-file-current-invalid-acn-response'),
    ]);

    $formRequest = CompanyFileCurrentFormRequest::create('/', 'POST', [
        'acn' => '123456',
    ]);

    $response = (new CompanyFileCurrentRequest(
        CompanyFileCurrentData::fromRequest($formRequest),
    ))->send();
})->throws(RequestException::class);
