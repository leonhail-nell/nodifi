<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use Illuminate\Testing\Assert;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

it('identifies net monthly income', function () {
    $applicant = new CompanyApplicant([
        'IncomePrior' => [
            '@StartDate' => '2018-07-01',
            '@EndDate' => '2019-06-30',
        ],
        'IncomeRecent' => [
            '@StartDate' => '2020-07-01',
            '@EndDate' => '2021-06-30',
        ],
        'IncomeYearToDate' => [
            '@StartDate' => '2021-07-01',
            '@EndDate' => null,
        ],
        'IncomePrevious' => [
            '@StartDate' => '2019-07-01',
            '@EndDate' => '2020-06-30',
        ],
    ]);

    Assert::assertArraySubset([
        [
            'start_date' => '2021-07-01',
            'end_date' => null,
        ],
        [
            'start_date' => '2020-07-01',
            'end_date' => '2021-06-30',
        ],
        [
            'start_date' => '2019-07-01',
            'end_date' => '2020-06-30',
        ],
        [
            'start_date' => '2018-07-01',
            'end_date' => '2019-06-30',
        ],
    ], $applicant->income()->values()->all());
});

it('dedupes company applicant income', function () {
    $applicant = new CompanyApplicant([
        'BusinessIncome' => [
            [
                'start_date' => '2020-07-01',
                'end_date' => '2021-06-30',
            ],
            [
                'start_date' => '2021-07-01',
                'end_date' => null,
            ],
        ],
        'IncomeYearToDate' => [
            'start_date' => '2021-07-01',
            'end_date' => null,
        ],
        'IncomeRecent' => [
            'start_date' => '2020-07-01',
            'end_date' => '2021-06-30',
        ],
    ]);

    expect($applicant->income())->toHaveCount(2);

    Assert::assertArraySubset([
        [
            'start_date' => '2021-07-01',
            'end_date' => null,
        ],
        [
            'start_date' => '2020-07-01',
            'end_date' => '2021-06-30',
        ],
    ], $applicant->income()->values()->all());
});

it('identifies company applicant contact first name', function () {
    $applicant = new CompanyApplicant([
        'Contact' => [
            'ContactPerson' => [
                '@FirstName' => 'Testy',
            ],
        ],
    ]);

    expect($applicant->contactFirstName())->toBe('Testy');
});

it('identifies company applicant contact last name', function () {
    $applicant = new CompanyApplicant([
        'Contact' => [
            'ContactPerson' => [
                '@Surname' => 'Test',
            ],
        ],
    ]);

    expect($applicant->contactLastName())->toBe('Test');
});

it('identifies company applicant contact email', function () {
    $applicant = new CompanyApplicant([
        'Contact' => [
            '@Email' => 'company.applicant@nodifi.test',
        ],
    ]);

    expect($applicant->contactEmail())->toBe('company.applicant@nodifi.test');
});

it('identifies company applicant contact mobile', function () {
    $applicant = new CompanyApplicant([
        'Contact' => [
            'OfficeMobile' => [
                '@Number' => '0498 765 432',
            ],
        ],
    ]);

    expect($applicant->contactMobile())->toBe('0498765432');
});

it('identifies company applicant contact office', function () {
    $applicant = new CompanyApplicant([
        'Contact' => [
            'OfficePhone' => [
                '@Number' => '08 8123 4567',
            ],
        ],
    ]);

    expect($applicant->contactOffice())->toBe('0881234567');
});

it('identifies company applicant contact other', function () {
    $applicant = new CompanyApplicant([
        'Contact' => [
            'OfficePhone' => [
                '@Number' => '08 8123 4567',
            ],
        ],
    ]);

    expect($applicant->contactOther())->toBe('0881234567');
});

it('identifies company applicant contact home', function () {
    $applicant = new CompanyApplicant();

    expect($applicant->contactHome())->toBeNull();
});

it('identifies as business applicant', function () {
    expect((new CompanyApplicant())->isBusiness())->toBeTrue();
});
