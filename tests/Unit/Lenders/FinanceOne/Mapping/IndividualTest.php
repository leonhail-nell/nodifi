<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps applicant', function () {
    $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

    expect(
        Arr::except(
            $individual,
            ['residential.postal.address']
        )
    )->toMatchSnapshot();
});

it('correctly maps benefit and income type', function () {
    $this->application->primaryApplicant()->incomes()->delete();

    $this->application->primaryApplicant()->incomes()->save(
        Income::factory()->make([
            'kind_id' => (string) IncomeKind::familyTaxBenefit(),
            'start_date' => '2011-01-08',
            'end_date' => null,
            'income_situation' => 'current',
        ])
    );

    $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

    $this->assertNotEmpty($individual['employment']['current']['benefits']);
    $this->assertSame('benefit_family_tax', $individual['employment']['current']['benefits'][0]['benefitType']);
    $this->assertSame('benefit_family_tax', $individual['incomes'][0]['type']);
});
