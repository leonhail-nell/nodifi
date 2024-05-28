<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\PpsrError;
use App\Equifax\Enums\ReportType;
use App\Equifax\Ppsr\Data\Responses\FailedPpsrData;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Response;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns failed data correctly', function (
    string $xmlPath,
    PpsrError $title,
    string $message,
    int $code,
) {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $report = EquifaxReport::factory()->failed()->create([
        'id' => '896943654378926080',
        'user_id' => $actor->id,
        'equifax_id' => '6461-4102-7247',
        'response' => $this->xmlFixture('equifax/errors/ppsr/validation-invalid-request'),
        'created_at' => '2024-03-25 12:46:00',
        'report_type' => ReportType::PpsrSearch->value,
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
        PpsrError::InvalidRequest,
        'Invalid Request',
        Response::HTTP_BAD_REQUEST,
    ],
]);

it('returns failed data if response is empty', function () {
    $report = EquifaxReport::factory()->failed()->create([
        'response' => null,
    ]);

    expect(FailedPpsrData::from($report))
        ->title->toBe(PpsrError::InvalidRequest)
        ->message->toBe(PpsrError::InvalidRequest->value)
        ->code->toBe(Response::HTTP_BAD_REQUEST);
});
