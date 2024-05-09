<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\Responses\ScoreSeekerData;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('returns the completed score seeker data correctly', function () {
    Date::setTestNow('2024-03-23 03:40:21');

    $actor = $this->resolveActor('user');
    $actor->defaultGroup->settings->canUseEquifax = true;
    $actor->defaultGroup->save();

    $equifaxReport = EquifaxReport::factory()->create([
        'user_id' => $actor->id,
        'group_id' => $actor->defaultGroup->id,
        'status' => Status::Complete,
        'form_request' => [
            'reportType' => ScoreSeekerReportType::Behavioural->value,
            'firstGivenName' => 'John Equi',
            'familyName' => 'Fox',
            'permissionType' => PermissionType::ConsumerCommercial->value,
            'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
            'enquiryAmount' => 1500,
            'fileNumber' => 'SBehRef01',
            'currentAddress' => [
                'unitNumber' => '12',
                'streetNumber' => '4',
                'streetName' => 'Hunstman',
                'streetType' => 'CTR',
                'suburb' => 'Pyrmont',
                'state' => 'NSW',
                'countryCode' => 'AU',
                'postcode' => '2011',
            ],
        ],
        'response' => $this->xmlFixture('equifax/multiple-score-responses'),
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
        ->fullName->toBe('John Equi Fox')
        ->currentAddress->toBe('12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011');
});

it('returns score seeker data if values are missing from form request', function () {
    $report = EquifaxReport::factory()->create([
        'id' => '896943654378926080',
        'equifax_id' => '6461-4102-7247',
        'status' => Status::Complete,
        'form_request' => [
            'reportType' => ScoreSeekerReportType::Behavioural->value,
            'permissionType' => PermissionType::ConsumerCommercial->value,
        ],
    ]);

    expect(ScoreSeekerData::from($report))
        ->fullName->toBeEmpty()
        ->currentAddress->toBeEmpty()
        ->fileNumber->toBeEmpty()
        ->reportType->toBe(ScoreSeekerReportType::Behavioural)
        ->accountType->code->toBeNull()
        ->enquiryAmount->toFloat()->toBe(0.0);
});
