<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\Responses\ScoreSeekerData;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('it returns the completed score seeker data correctly', function () {
    Date::setTestNow('2024-03-23 03:40:21');

    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'status' => Status::Complete,
        'enquiry_amount' => 1500,
        'file_number' => 'SBehRef01',
        'response' => $this->xmlFixture('equifax/multiple-score-responses'),
        'first_name' => 'Anne',
        'last_name' => 'Hunt',
        'current_address' => '12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011',
    ]);

    expect($dto = ScoreSeekerData::from($equifaxReport))
        ->toMatchSnapshot()
        ->and($dto)
        ->reportType->toBe(ScoreSeekerReportType::Behavioural)
        ->accountType->code->toBe(ConsumerAccountTypeCode::BuyNowPayLaterFacility)
        ->enquiryAmount->toEqual(Money::make(1500))
        ->fileNumber->toBe('SBehRef01')
        ->scorecard->not->toBeEmpty()
        ->scorecard->equifaxId->toBe('171128-V3M2L-000DY')
        ->scorecard->scores->toHaveCount(3)
        ->fullName->toBe('Anne Hunt')
        ->currentAddress->toBe('12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011');
});
