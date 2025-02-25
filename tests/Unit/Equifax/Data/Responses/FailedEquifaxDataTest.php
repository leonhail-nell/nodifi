<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\Responses\FailedEquifaxData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\ScoreSeekerError;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Response;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns failed data correctly', function (
    string $xmlPath,
    ScoreSeekerError $title,
    string $message,
    int $code,
) {
    $report = EquifaxReport::factory()->failed()->create([
        'id' => '896943654378926080',
        'equifax_id' => '6461-4102-7247',
        'response' => $this->xmlFixture("equifax/errors/{$xmlPath}"),
        'created_at' => '2024-03-25 12:46:00',
    ]);

    expect($data = EquifaxReportData::from($report))
        ->toMatchSnapshot()
        ->success->toBeNull()
        ->and($data->failure)
        ->title->toBe($title)
        ->message->toBe($message)
        ->code->toBe($code);
})->with([
    'Invalid Request' => [
        'invalid-request',
        ScoreSeekerError::InvalidRequest,
        'Request invalid',
        Response::HTTP_BAD_REQUEST,
    ],
    'Not Found' => [
        'not-found',
        ScoreSeekerError::NoReportReturned,
        'NO EXISTING FILE FOUND FOR THE SUBJECT OF YOUR ENQUIRY',
        Response::HTTP_NOT_FOUND,
    ],
    'Unsupported Scorecard' => [
        'unsupported-scorecard',
        ScoreSeekerError::UnsupportedScorecard,
        "The requested scorecard-id: 'EA_2.0_XY_NR_SCSK' is not compatible with the category, the user's permission-type-code and product-data-level-code combination. Please review your request and try again.",
        Response::HTTP_BAD_REQUEST,
    ],
    'Policy Falsified' => [
        'policy-falsified',
        ScoreSeekerError::InvalidRequest,
        'Policy Falsified',
        Response::HTTP_BAD_REQUEST,
    ],
    'Banned File' => [
        'banned-file',
        ScoreSeekerError::BannedFile,
        'Selected file is banned. Reported at 2024-03-18',
        Response::HTTP_BAD_REQUEST,
    ],
]);

it('returns failed data if response is empty', function () {
    $report = EquifaxReport::factory()->failed()->create([
        'response' => null,
    ]);

    expect(FailedEquifaxData::from($report))
        ->title->toBe(ScoreSeekerError::InvalidRequest)
        ->message->toBe(ScoreSeekerError::InvalidRequest->value)
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});

it('returns failed message correctly if company file current', function () {
    $report = EquifaxReport::factory()->failed()->create([
        'report_type' => ReportType::CompanyFileCurrent,
        'response' => $this->xmlFixture('equifax/errors/cfc-failed-to-obtain-asic'),
    ]);

    expect(FailedEquifaxData::fromModel($report))
        ->title->toBe(ScoreSeekerError::InvalidRequest)
        ->message->toBe('Failed to obtain ASIC extract')
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});
