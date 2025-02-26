<?php

declare(strict_types=1);

use App\Equifax\Enums\ReportType;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

beforeEach(function () {
    Date::setTestNow('2024-02-17');
});

it('disallows user if equifax feature is disabled', function () {
    $this->user = $this->resolveActor('user');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => false,
        ],
    ]);

    getJson(
        uri: route('api.v2.equifax-reports.download-reports'),
        headers: $this->authenticateAs($this->user)
    )
        ->assertForbidden();
});

it('downloads csv correctly', function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);

    EquifaxReport::factory()->createMany([
        [
            'equifax_id' => '1',
            'description' => 'John Doe - 45 Lorem, Ipsum doler',
            'report_type' => ReportType::CompanyFileCurrent,
            'status' => 'Failed',
            'user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
            'created_at' => Date::now()->subDays(4),
        ],
        [
            'equifax_id' => '2',
            'description' => 'Jane Doe - 42 Lorem, Ipsum doler',
            'report_type' => ReportType::ScoreSeeker,
            'status' => 'Complete',
            'user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
            'created_at' => Date::now()->subDays(5),
        ],
        [
            'equifax_id' => '3',
            'report_type' => ReportType::PpsrSearch,
            'user_id' => $this->user->id,
            'group_id' => $this->user->defaultGroup->id,
            'created_at' => Date::now()->subDays(30),
            'status' => 'Pending',
        ],
    ]);

    $response = getJson(
        uri: route('api.v2.equifax-reports.download-reports', [
            'dateFrom' => '2024-02-01',
            'dateTo' => '2024-02-14',
        ]),
        headers: $this->authenticateAs($this->user)
    )
        ->assertOk()
        ->assertDownload('equifax-reports-2024-02-01-2024-02-14.csv');

    $lines = explode("\n", trim($response->streamedContent()));

    expect(count($lines))->toBe(3);

    expect(str_getcsv($lines[1]))->toBe([
        ReportType::CompanyFileCurrent->value,
        'John Doe - 45 Lorem, Ipsum doler',
        'Failed',
        Date::now()->subDays(4)->format('m/d/Y \a\t h:i a'),
        '',
        $this->user->name.' - '.$this->user->email,
    ]);

    expect(str_getcsv($lines[2]))->toBe([
        ReportType::ScoreSeeker->value,
        'Jane Doe - 42 Lorem, Ipsum doler',
        'Complete',
        Date::now()->subDays(5)->format('m/d/Y \a\t h:i a'),
        '0.00',
        $this->user->name.' - '.$this->user->email,
    ]);
});

it('handles download without reports', function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);

    $response = getJson(
        uri: route('api.v2.equifax-reports.download-reports', [
            'dateFrom' => '2024-02-01',
            'dateTo' => '2024-02-14',
        ]),
        headers: $this->authenticateAs($this->user)
    )
        ->assertOk()
        ->assertDownload('equifax-reports-2024-02-01-2024-02-14.csv');

    expect(count(explode("\n", trim($response->streamedContent()))))->toBe(1);
});
