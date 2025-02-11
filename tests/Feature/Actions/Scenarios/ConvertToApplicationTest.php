<?php

declare(strict_types=1);

use App\Actions\Scenarios\ConvertToApplication;
use App\Enums\YesNo;
use App\Exceptions\ScenarioException;
use App\Http\Requests\Pages\Scenarios\ConvertToApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Business;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Kinds\Person as KindsPerson;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Scenarios');

it('converts a scenario to an action', function (
    array $payload,
    int $expectedAmountOfPeople,
    string $expectedLoanKind,
    string $expectedPersonPartKind,
    int $expectedAmountOfBusinesses,
    string $expectedBusinessKind,
) {
    $action = $this->app->get(ConvertToApplication::class);

    $scenario = Application::factory()->scenario()->create();

    $application = $action(ConvertToApplicationRequest::create('', '', $payload), $scenario);

    expect($application)->toBeInstanceOf(Application::class);
    expect($application->stage)->toEqual(ApplicationStage::active()->value);
    expect($application->status)->toEqual(ApplicationStatus::draft()->value);

    $loan = $application->loan;
    expect($loan->kind_id)->toEqual(Loan::{$expectedLoanKind}()->value);
    expect($loan->loan_type)->toEqual(LoanType::assetFinance()->value);

    $person = $application->people->first();
    expect($application->people->count())->toEqual($expectedAmountOfPeople);
    expect($person->kind_id)->toEqual(KindsPerson::individual()->value);
    expect($person->first_name)->toEqual($payload['first_name']);
    expect($person->last_name)->toEqual($payload['last_name']);
    expect($person->email)->toEqual($payload['email']);
    expect($person->mobile_phone)->toEqual($payload['mobile']);
    expect($person->parentParts->first()->kind_id)->toEqual(Part::{$expectedPersonPartKind}()->value);

    $business = $application->businesses->first();
    expect($application->businesses)->toHaveCount($expectedAmountOfBusinesses);

    if ($business) {
        expect($business->kind_id)->toEqual(Business::{$expectedBusinessKind}()->value);
        expect($business->abn_number)->toEqual('19619419028');
        expect($business->gst_registered)->toEqual(YesNo::Yes->value);
    }
})->with('convertsAScenarioToAnActionDataProvider');

it('throws an error when scenario has no lead', function () {
    $action = $this->app->get(ConvertToApplication::class);

    $scenario = Application::factory()->scenario()->create();
    $scenario->leads()->delete();

    $this->expectException(ScenarioException::class);
    $this->expectExceptionCode(1);

    $action(ConvertToApplicationRequest::create('', '',
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Consumer - Individual',
        ]
    ), $scenario);
});

dataset('convertsAScenarioToAnActionDataProvider', function () {
    yield 'Consumer Individual' => [
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Consumer - Individual',
        ],
        1,
        'individual',
        'applicant',
        0,
        '',
    ];

    yield 'Consumer Joint' => [
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Consumer - Joint',
        ],
        2,
        'individual',
        'applicant',
        0,
        '',
    ];

    yield 'Commercial Company' => [
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Commercial - Company',
            'person_part_kind' => '3-3',
        ],
        1,
        'company',
        'beneficialOwner',
        1,
        'company',
    ];

    yield 'Commercial Partnership' => [
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Commercial - Partnership',
        ],
        1,
        'partnership',
        'partner',
        1,
        'partnership',
    ];

    yield 'Commercial Trust Individual' => [
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Commercial - Trust - Individual Trustee',
        ],
        1,
        'trust',
        'trustee',
        1,
        'trust',
    ];

    yield 'Commercial Trust Company' => [
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Commercial - Trust - Company Trustee',
            'person_part_kind' => '3-4',
        ],
        1,
        'trust',
        'director',
        2,
        'trust',
    ];

    yield 'Commercial Sole Trader' => [
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Commercial - Sole Trader',
        ],
        1,
        'soleTrader',
        'applicant',
        0,
        '',
    ];

    yield 'Commercial Chattel Mortgage' => [
        [
            'first_name' => 'Barney',
            'last_name' => 'Rubble',
            'mobile' => '0412 345 678',
            'email' => 'barney@rubble.test',
            'application_type' => 'Commercial - PAYG Chattel Mortgage',
        ],
        1,
        'individual',
        'applicant',
        0,
        '',
    ];
});
