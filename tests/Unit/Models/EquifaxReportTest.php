<?php

declare(strict_types=1);

use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\ReportType;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\User;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

it('ensure proper encryption for xml', function () {
    $user = User::factory()->withDefaultGroup([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ])->active()->create();

    $equifax = $user->equifaxReports()->save(
        EquifaxReport::factory()->make([
            'user_id' => $user->id,
        ])->group()->associate($user->defaultGroup)
    );

    expect($equifax)
        ->request->toBe($this->xmlFixture('equifax/equifax-report-request'))
        ->getRawOriginal('request')->not->toBe($this->xmlFixture('equifax/equifax-report-request'))
        ->response->toBe($this->xmlFixture('equifax/equifax-report-response'))
        ->getRawOriginal('response')->not->toBe($this->xmlFixture('equifax/equifax-report-response'));
});

it('retrieves an updated description for application scoped report where appropriate', function (
    ?ReportMethod $reportMethod,
    ReportType $reportType,
    ?string $name,
    string $description,
    string $expected,
) {
    $user = User::factory()->withDefaultGroup([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ])->active()->create();

    $application = Application::factory()
        ->for($user, 'owner')
        ->for($user->defaultGroup)
        ->create();

    $equifax = EquifaxReport::factory()
        ->for($application)
        ->for($user)
        ->for($user->defaultGroup)
        ->create([
            'report_type' => $reportType,
            'name' => $name,
            'description' => $description,
            'form_request' => (new FakeEquifaxApplyRequest([
                'reportMethod' => $reportMethod?->value,
                'fileNumber' => '123',
            ]))->all(),
        ]);

    expect($equifax->description)->toBe($expected);
})->with([
    'Method is Personal Details' => [
        ReportMethod::PersonalDetails,
        ReportType::Apply,
        'Matthew Hunt',
        '12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
        'Matthew Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
    ],
    'Method is File Number' => [
        ReportMethod::FileNumber,
        ReportType::CommercialApply,
        null,
        'File Number: 123',
        'File Number: 123',
    ],
    'Report Type is Not Equifax Apply' => [
        null,
        ReportType::ScoreSeeker,
        null,
        'This is score seeker',
        'This is score seeker',
    ],
]);

it('retrieves the stored description for report not linked to an application', function () {
    $user = User::factory()->withDefaultGroup([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ])->active()->create();

    $equifax = $user->equifaxReports()->save(
        EquifaxReport::factory()->make([
            'user_id' => $user->id,
            'description' => 'This is test description',
        ])->group()->associate($user->defaultGroup)
    );

    expect($equifax)
        ->application->toBeNull()
        ->description->toBe('This is test description');
});
