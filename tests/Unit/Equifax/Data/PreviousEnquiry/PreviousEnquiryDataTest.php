<?php

declare(strict_types=1);

use App\Equifax\Data\PreviousEnquiry\PreviousEnquiryData;
use App\Models\Application\EquifaxReport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns previous enquiry request data correctly', function () {
    Date::setTestNow('2024-03-23 03:40:21');

    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->success()->create([
        'user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'response' => $this->xmlFixture('equifax/multiple-score-responses'),
        'equifax_id' => 'equi-001',
    ]);

    expect($previousEnquiry = PreviousEnquiryData::fromEquifaxReport($equifaxReport))
        ->toMatchSnapshot()
        ->and($previousEnquiry)
        ->enquiryId->toBe('equi-001');
});
