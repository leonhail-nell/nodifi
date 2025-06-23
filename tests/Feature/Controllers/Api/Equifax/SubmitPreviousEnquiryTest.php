<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\PreviousEnquiryRequest;
use App\Jobs\SubmitPreviousEnquiry;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Faking\MockResponse;

use Saloon\Laravel\Facades\Saloon;

use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Previous-Enquiry');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);
});

it('stores pdf from previous enquiry response', function () {
    Storage::fake();
    Date::setTestNow('2024-03-01 03:00:48');

    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-previous-enquiry-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'equifax_id' => '240326-DB35B-77291',
    ]);

    $filePath = 'equifax/apply/240326-DB35B-77291.pdf';

    SubmitPreviousEnquiry::dispatch($equifaxReport);

    expect(EquifaxReport::firstWhere([
        'equifax_id' => '240326-DB35B-77291',
    ]))->pdf_path->toBe($filePath);

    Storage::assertExists($filePath);
});

it('does not update equifax report data if invalid enquiry id', function () {
    Storage::fake();
    Date::setTestNow('2024-03-01 03:00:48');

    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-invalid-previous-enquiry'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'equifax_id' => '122332434324',
    ]);

    SubmitPreviousEnquiry::dispatch($equifaxReport);

    expect(EquifaxReport::firstWhere([
        'equifax_id' => '122332434324',
    ]))->pdf_path->toBeNull();

    Storage::directoryMissing('equifax/apply');
})->throws(RequestException::class);

it('returns pdf link if previous enquiry request was successful', function () {
    Storage::fake();
    Date::setTestNow('2024-03-27 03:00:48');

    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-previous-enquiry-response'),
    ]);

    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'equifax_id' => '240326-DB35B-77291',
    ]);

    SubmitPreviousEnquiry::dispatch($equifaxReport);

    getJson(
        uri: route('api.v2.equifax-reports.show', $equifaxReport),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function ($response) {
            expect($response)
                ->toHaveDataStructure(EquifaxReportData::class)
                ->and($response->json())
                ->links->pdf->not->toBeNull()
                ->equifaxId->toBe('240326-DB35B-77291');
        });

    Storage::assertExists('equifax/apply/240326-DB35B-77291.pdf');
});

it('returns pdf link null if previous enquiry request was unsuccessful', function () {
    Storage::fake();
    Date::setTestNow('2024-03-27 03:00:48');

    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-invalid-previous-enquiry'),
    ]);

    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'equifax_id' => '324234234234',
    ]);

    SubmitPreviousEnquiry::dispatch($equifaxReport);

    getJson(
        uri: route('api.v2.equifax-reports.show', $equifaxReport),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function ($response) {
            expect($response)
                ->toHaveDataStructure(EquifaxReportData::class)
                ->and($response->json())
                ->links->pdf->toBeNull();
        });

    Storage::directoryMissing('equifax/apply');
})->throws(RequestException::class);

it('will not store the pdf path if upload is failed', function () {
    Storage::fake();

    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-previous-enquiry-response-without-binary'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'status' => Status::Pending,
        'pdf_path' => null,
    ]);

    SubmitPreviousEnquiry::dispatch($equifaxReport);

    expect($equifaxReport->fresh())
        ->pdf_path->toBeNull()
        ->status->toBe(Status::Failed);

    Storage::directoryMissing('equifax/apply');
});

it('will set the status to complete if file already exist', function () {
    Storage::fake();
    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-previous-enquiry-response'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'equifax_id' => '240326-DB35B-77291',
        'status' => Status::Running,
    ]);

    Storage::put('equifax/apply/240326-DB35B-77291.pdf', '');
    SubmitPreviousEnquiry::dispatch($equifaxReport);
    Storage::assertExists('equifax/apply/240326-DB35B-77291.pdf');

    expect($equifaxReport->fresh()->status)->toBe(Status::Complete);
});

it('stores pdf in the correct file path', function (
    ReportType $reportType,
    string $equifaxId,
    string $expectedFilePath,
) {
    Storage::fake();
    Saloon::fake([
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-previous-enquiry-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/beneficial-owner-pdf'),
    ]);

    $equifaxReport = EquifaxReport::factory()->create([
        'equifax_id' => $equifaxId,
        'report_type' => $reportType,
    ]);

    SubmitPreviousEnquiry::dispatch($equifaxReport);

    expect($equifaxReport->fresh())->pdf_path->toBe($expectedFilePath);
    Storage::assertExists($expectedFilePath);
})->with([
    [ReportType::Apply, '240326-DB35B-77291', 'equifax/apply/240326-DB35B-77291.pdf'],
    [ReportType::CompanyBeneficialOwnership, '241127-AN0TB-000FM', 'equifax/cbo/241127-AN0TB-000FM.pdf'],
]);

it('has the correct exponential backoff intervals set for the job', function () {
    $equifaxReport = EquifaxReport::factory()->make();
    $job = new SubmitPreviousEnquiry($equifaxReport);

    expect($job->backoff())->toBe([5, 30, 120]);
});
