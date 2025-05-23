<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\EquifaxApplyFileData;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Models\Application\EquifaxReport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax');

it('maps correctly to old snapshot from equifax report', function () {
    $equifaxReport = EquifaxReport::factory()->create([
        'id' => '892612274473336832',
        'user_id' => '1',
        'form_request' => [
            'fileNumber' => '203220818',
            'scorecardId' => [
                InterfaceScoreCard::Comprehensive->value,
            ],
            'consentAndReport' => [
                ConsentAndReport::Default->value,
            ],
            'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
            'enquiryAmount' => 1500,
            'permissionType' => PermissionType::Consumer->value,
            'reportMethod' => ReportMethod::PersonalDetails->value,
        ],
    ]);

    expect(EquifaxApplyFileData::fromEquifaxReport($equifaxReport))
        ->toMatchSnapshot();
});
