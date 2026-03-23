<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Models\Application\Application;
use App\Models\Application\Income;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('corrects british credit authority type', function (
    string $british,
    string $american,
) {
    $payload = [
        'type' => 'salesforce-account-provision',
        'attributes' => [
            'input' => [
                'business' => [
                    'credit_authority_type' => $british,
                ],
            ],
        ],
    ];

    $inputs = ProxyHelpers::standardPayload($payload);

    expect($inputs)->business->creditAuthorityType->toBe($american);
})->with('britishAmericanProvider');

it('restricts length of legal business name', function () {
    $payload = [
        'type' => 'salesforce-account-provision',
        'attributes' => [
            'input' => [
                'business' => [
                    'legal_business_name' => 'Victorian Property Finance Pty Ltd as trustee for The Doug and Claire Owens Family Trust',
                ],
            ],
        ],
    ];

    $inputs = ProxyHelpers::standardPayload($payload);

    expect($inputs)->business->legalBusinessName->toBe('Victorian Property Finance Pty Ltd as trustee for The Doug and Claire Owens Fami');
});

it('restricts length of partner name', function () {
    $payload = [
        'type' => 'salesforce-account-provision',
        'attributes' => [
            'input' => [
                'business' => [
                    'partner_name' => 'Victorian Property Finance Pty Ltd as trustee for The Doug and Claire Owens Family Trust',
                ],
            ],
        ],
    ];

    $inputs = ProxyHelpers::standardPayload($payload);

    expect($inputs)->business->partnerName->toBe('Victorian Property Finance Pty Ltd as trustee for The Doug and Claire Owens Fami');
});

it('calculates client age', function (mixed $date, int $age) {
    Carbon::setTestNow('2023-02-24 UTC');
    $this->assertSame($age, ProxyHelpers::getClientAge($date));
})->with('clientAgeProvider');

it('correctly returns term previous employment', function (
    string $startDate,
    string $endDate,
    float $expected,
) {
    $application = Application::factory()->create();

    $application->incomes()->save(
        Income::factory()->previousPaygEmployment()->create([
            'start_date' => $startDate,
            'end_date' => $endDate,
        ])
    );

    expect(ProxyHelpers::getTimeInPreviousEmploymentMonths($application->incomes))->toBe($expected);
})->with('datesProvider');

it('returns zero when incomes has no previous employment', function () {
    $application = Application::factory()->create();

    $application->incomes()->save(
        Income::factory()->currentPaygEmployment()->create()
    );

    $application->incomes()->save(
        Income::factory()->secondaryAgePension()->create()
    );

    expect(ProxyHelpers::getTimeInPreviousEmploymentMonths($application->incomes))->toBe(0);
});

it('correctly sets locked discount as customer discount rate', function () {
    $application = Application::factory()->owned()->withLoan([
        'customer_discount_rate' => 30,
    ])->create();

    $application->owner->userSetting()->update([
        'locked_discount' => 2,
    ]);

    expect(ProxyHelpers::setCustomerDiscountRate($application->loan))->toBe(2.0);
});

it('defaults to customer discount rate when locked discount is not set', function (
    mixed $actual,
    float $expected,
) {
    $application = Application::factory()->owned()->withLoan([
        'customer_discount_rate' => $actual,
    ])->create();

    $application->owner->userSetting()->update([
        'locked_discount' => null,
    ]);

    expect(ProxyHelpers::setCustomerDiscountRate($application->loan))->toBe($expected);
})->with([
    'Customer discount rate is integer' => [30, 30.0],
    'Customer discount rate is string' => ['15.24', 15.24],
    'Customer discount rate is null' => [null, 0.0],
]);

it('returns zero when incomes has no current employment', function () {
    $application = Application::factory()->create();

    $application->incomes()->save(
        Income::factory()->secondaryAgePension()->create()
    );

    expect(ProxyHelpers::getTimeInEmploymentMonths($application->incomes))->toBe(0);
});

it('returns correctly term current employment', function (
    callable $currentIncome,
    float $expectedDuration,
) {
    Carbon::setTestNow('2024-10-24 UTC');
    $application = Application::factory()->create();

    $application->incomes()->save(
        $currentIncome()
    );

    expect(ProxyHelpers::getTimeInEmploymentMonths($application->incomes))->toBe($expectedDuration);
})->with([
    'PAYG Employment' => [fn () => Income::factory()->currentPaygEmployment()->create(), 100.2],
    'Self Employed' => [fn () => Income::factory()->currentSelfEmployed()->create(['start_date' => '2023-08-01']), 15.0],
    'Business Income' => [fn () => Income::factory()->currentBusinessIncome()->create(), 75.86666666666666],
    'Company Director Income' => [fn () => Income::factory()->currentCompanyDirectorIncome()->create(), 161.1],
]);

dataset('britishAmericanProvider', function () {
    yield 'Australian Credit Licence' => ['Australian Credit License', 'Australian Credit Licence'];

    yield 'Authorised Credit Representative' => ['Authorised Credit Representative', 'Authorised Credit Representative'];

    yield 'Unlicenced' => ['Unlicensed', 'Unlicenced'];

    yield 'Other Licence' => ['Other License', 'Other Licence'];
});

dataset('clientAgeProvider', function () {
    yield 'Date instance' => [Date::parse('2005-02-24'), 18];

    yield 'String' => ['2005-02-24', 18];

    yield 'Null' => [null, 0];
});

dataset('datesProvider', function () {
    yield 'Over years' => ['2016-08-01', '2019-08-01', 36.5];

    yield 'Within a year' => ['2019-11-01', '2019-12-31', 2.0];
});
