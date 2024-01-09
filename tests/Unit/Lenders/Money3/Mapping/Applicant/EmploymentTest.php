<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Employment;
use App\Lenders\Integrations\Money3\Enum\IndustryType;
use App\Lenders\Integrations\Money3\Enum\ProfitType;
use App\Models\Application\Income;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps employment', function () {
    expect(
        Arr::except(
            Employment::fromModel($this->application->primaryApplicant()->incomes->first->isPAYGEmployment())->toArray(),
            ['id']
        )
    )->toMatchSnapshot();
});

it('correctly sets employer name', function (string $state, array $employerDetails, string $expected) {
    $this->application->primaryApplicant()->incomes()->delete();
    $income = $this->application->primaryApplicant()->incomes()->save(
        Income::factory()->for($this->application)->{$state}()->make($employerDetails)
    );

    $employment = Employment::fromModel($income)->toArray();

    expect($employment['employerName'])->toBe($expected);
})->with([
    'PAYG Employment' => [
        'currentPaygEmployment',
        [
            'employer_name' => 'Babu Corporation',
            'lender' => [
                'money3' => [
                    'industry' => 'Accounting',
                    'occupation' => 'Accountant',
                ],
            ],
        ],
        'Babu Corporation',
    ],
    'Self Employed' => [
        'currentSelfEmployed',
        [
            'business_name' => 'Selfie Capture Business',
            'lender' => [
                'money3' => [
                    'industry' => 'Accounting',
                    'occupation' => 'Accountant',
                ],
            ],
        ],
        'Selfie Capture Business',
    ],
]);

test('job title is always same with occupation', function () {
    $this->application->primaryApplicant()->incomes()->delete();
    $income = $this->application->primaryApplicant()->incomes()->save(
        Income::factory()->for($this->application)->currentPaygEmployment()->make([
            'lender' => [
                'money3' => [
                    'industry' => 'Accounting',
                    'occupation' => 'Accountant',
                ],
            ],
        ])
    );

    $employment = Employment::fromModel($income)->toArray();

    expect($employment['jobTitle'])->toBe('Accountant');
});

it('sets se profit type always to net when self employed', function () {
    $this->application->primaryApplicant()->incomes()->delete();
    $income = $this->application->primaryApplicant()->incomes()->save(
        Income::factory()->for($this->application)->currentSelfEmployed()->make([
            'lender' => [
                'money3' => [
                    'industry' => 'Accounting',
                    'occupation' => 'Accountant',
                ],
            ],
        ])
    );

    $employment = Employment::fromModel($income);

    EnumAssertions::assertSameEnum(ProfitType::net(), $employment->seProfitType);
});

it('omits se profit type when payg employment', function () {
    $this->application->primaryApplicant()->incomes()->delete();
    $income = $this->application->primaryApplicant()->incomes()->save(
        Income::factory()->for($this->application)->currentPaygEmployment()->make([
            'lender' => [
                'money3' => [
                    'industry' => 'Accounting',
                    'occupation' => 'Accountant',
                ],
            ],
        ])
    );

    $this->assertArrayNotHasKey('seProfitType', Employment::fromModel($income)->toArray());
});

it('correctly sets se industry type', function () {
    $this->application->primaryApplicant()->incomes()->delete();
    $income = $this->application->primaryApplicant()->incomes()->save(
        Income::factory()->for($this->application)->currentPaygEmployment()->make([
            'lender' => [
                'money3' => [
                    'industry' => 'Design, Direction and Creative Management',
                    'occupation' => 'Accountant',
                ],
            ],
        ])
    );

    $employment = Employment::fromModel($income);

    EnumAssertions::assertSameEnum(IndustryType::designDirectionAndCreativeManagement(), $employment->seIndustryType);
});

dataset('employerNameProvider', function () {
});
