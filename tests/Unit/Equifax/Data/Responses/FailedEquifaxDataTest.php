<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\Responses\FailedEquifaxData;
use App\Equifax\Enums\ErrorType;
use App\Equifax\Enums\ReportType;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Response;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns failed data correctly', function (
    string $xmlPath,
    string $title,
    string $message,
    int $code,
) {
    $report = EquifaxReport::factory()->failed()->create([
        'id' => '896943654378926080',
        'equifax_id' => '6461-4102-7247',
        'report_type' => ReportType::ScoreSeeker->value,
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
        ErrorType::InvalidRequest->value,
        'Request invalid',
        Response::HTTP_BAD_REQUEST,
    ],
    'Not Found' => [
        'not-found',
        ErrorType::NoReportReturned->value,
        'NO EXISTING FILE FOUND FOR THE SUBJECT OF YOUR ENQUIRY',
        Response::HTTP_NOT_FOUND,
    ],
    'Unsupported Scorecard' => [
        'unsupported-scorecard',
        ErrorType::UnsupportedScorecard->value,
        "The requested scorecard-id: 'EA_2.0_XY_NR_SCSK' is not compatible with the category, the user's permission-type-code and product-data-level-code combination. Please review your request and try again.",
        Response::HTTP_BAD_REQUEST,
    ],
    'Policy Falsified' => [
        'policy-falsified',
        ErrorType::InvalidRequest->value,
        'Policy Falsified',
        Response::HTTP_BAD_REQUEST,
    ],
    'Banned File' => [
        'banned-file',
        ErrorType::BannedFile->value,
        'Selected file is banned. Reported at 2024-03-18',
        Response::HTTP_BAD_REQUEST,
    ],
]);

it('returns failed data if response is empty', function () {
    $report = EquifaxReport::factory()->failed()->create([
        'response' => null,
    ]);

    expect(FailedEquifaxData::fromReportTypeXml(ReportType::Apply, $report->response))
        ->title->toBe(ErrorType::InvalidRequest->value)
        ->message->toBe(ErrorType::InvalidRequest->value)
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});

it('returns failed message correctly if company file current', function () {
    $report = EquifaxReport::factory()->failed()->create([
        'report_type' => ReportType::CompanyFileCurrent,
        'response' => $this->xmlFixture('equifax/errors/cfc-failed-to-obtain-asic'),
    ]);

    expect(FailedEquifaxData::fromReportTypeXml(ReportType::CompanyFileCurrent, $report->response))
        ->title->toBe(ErrorType::InvalidRequest->value)
        ->message->toBe('Failed to obtain ASIC extract')
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});
