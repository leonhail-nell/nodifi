<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\SaloonRequests\CompanyFileCurrentRequest;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Jobs\SubmitCompanyFileCurrent;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\User;
use Illuminate\Support\Facades\Storage;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\MocksPdfGenerator;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MocksPdfGenerator::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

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

it('does not update the description if associated to an application', function () {
    Storage::fake();
    Saloon::fake([
        CompanyFileCurrentRequest::class => MockResponse::fixture('equifax/company-file-current-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()
        ->for(Application::factory()->create())
        ->create([
            'description' => 'ACN: 550 589 047',
            'report_type' => ReportType::CompanyFileCurrent,
            'status' => Status::Pending,
            'form_request' => [
                'acn' => '550589047',
            ],
        ]);

    SubmitCompanyFileCurrent::dispatch(
        $equifaxReport
    );

    expect($equifaxReport->fresh())
        ->status->toBe(Status::Complete)
        ->equifax_id->toBe('241202-E6E48-60576')
        ->description->toBe('ACN: 550 589 047')
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});
