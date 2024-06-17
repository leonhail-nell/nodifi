<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\Responses\FailedEquifaxData;
use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\ScoreSeekerError;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Enums\Status;
use App\Equifax\Requests\PpsrFormRequest;
use App\Models\Application\EquifaxReport;
use App\Models\Application\PpsrDetail;
use Illuminate\Http\Response;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns correct success data for ppsr search report type', function () {
    Date::setTestNow('2024-03-23 03:40:21');

    $actor = $this->resolveActor('user');
    $actor->first_name = 'John';
    $actor->last_name = 'Dope';
    $actor->save();

    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'id' => '896943654378926080',
        'user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'equifax_id' => '6461-4102-7247',
        'status' => Status::Complete,
        'report_type' => ReportType::PpsrSearch->value,
    ]);

    $ppsrDetails = PpsrDetail::factory(2)
        ->searchCertificate()
        ->for($equifaxReport)
        ->create();

    expect($dto = EquifaxReportData::from($equifaxReport))
        ->toMatchSnapshot()
        ->and($dto)
        ->fullName->toBe('John Dope')
        ->success->ppsrAttachments->toBeInstanceOf(DataCollection::class);
});

it('returns correct description for each search method', function (
    string $searchTerm,
    SearchMethod $searchMethod,
    string $expectedDescription,
) {
    $request = new PpsrFormRequest([
        'validateVIN' => false,
        'searchTerm' => $searchTerm,
        'numberType' => SerialNumberType::Vin->value,
        'searchMethod' => $searchMethod->value,
        'collateralClass' => CollateralClass::MotorVehicle->value,
    ]);

    expect($request->description())->toBe($expectedDescription);
})->with([
    'Serial' => [
        '123456789',
        SearchMethod::SerialNumber,
        'Serial: MotorVehicle, VIN, 123456789',
    ],
    'Registration' => [
        '987654321',
        SearchMethod::RegistrationNumber,
        'Registration: 987654321',
    ],
]);

it('ensures failed data is not empty if status is failed', function () {
    $equifaxReport = EquifaxReport::factory()->create([
        'status' => Status::Failed,
        'report_type' => ReportType::Apply->value,
        'response' => $this->xmlFixture('equifax/errors/not-found'),
    ]);

    expect($data = EquifaxReportData::from($equifaxReport))
        ->success->toBeNull()
        ->and($data->failure)
        ->tobeInstanceOf(FailedEquifaxData::class)
        ->title->toBe(ScoreSeekerError::NoReportReturned)
        ->message->toBe('NO EXISTING FILE FOUND FOR THE SUBJECT OF YOUR ENQUIRY')
        ->code->toBe(Response::HTTP_NOT_FOUND);
});
