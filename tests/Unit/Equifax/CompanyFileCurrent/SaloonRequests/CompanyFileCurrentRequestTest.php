<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\SaloonRequests\CompanyFileCurrentRequest;
use App\Models\Application\EquifaxReport;
use App\User;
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

    $equifaxReport = EquifaxReport::factory()
        ->for(User::factory()->create())
        ->create([
            'form_request' => [
                'acn' => '600819609',
            ],
        ]);

    $response = CompanyFileCurrentRequest::make(CompanyFileCurrentData::fromEquifaxReport($equifaxReport), $equifaxReport->user)->send();

    $this->assertTrue($response->ok());
});

it('fails the status if acn is invalid', function () {
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture('equifax/company-file-current-invalid-acn-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()
        ->for(User::factory()->create())
        ->create([
            'form_request' => [
                'acn' => '123456',
            ],
        ]);

    CompanyFileCurrentRequest::make(CompanyFileCurrentData::fromEquifaxReport($equifaxReport), $equifaxReport->user)->send();
})->throws(RequestException::class);
