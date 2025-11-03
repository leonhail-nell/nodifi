<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe('IncomeSplit::split()', function () {
    it('splits the income between two parties', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create([
            'investment_income' => 1000.00,
        ]));
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->split(60);

        expect(IncomeSplit::make($income))
            ->primarySplitAmount()->toFloat()->toBe(600.00)
            ->secondarySplitAmount()->toFloat()->toBe(400.00)
            ->primarySplit()->toBe(60)
            ->secondarySplit()->toBe(40);

        expect($income->primary_income_split)->toBe(60);

        expect($income->people)
            ->toHaveCount(2)
            ->pluck('id')->toArray()->toEqualCanonicalizing([
                $primary->id,
                $secondary->id,
            ]);
    });

    it('allows a max of 100% split', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->split(110);

        expect($income->primary_income_split)->toBe(100);
    });

    it('allows a min of 0% split', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->split(-10);

        expect($income->primary_income_split)->toBe(0);
    });

    it('forces a 100% split if theres only one applicant', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $primary = $application->people()->save(Person::factory()->applicant()->create());

        IncomeSplit::make($income)->split(60);

        expect($income->primary_income_split)->toBe(100);

        expect($income->people)
            ->toHaveCount(1)
            ->pluck('id')->toArray()->toEqualCanonicalizing([
                $primary->id,
            ]);
    });

    it('forces a 0% split when theres only a secondary person', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->split(60);

        expect($income->primary_income_split)->toBe(0);

        expect($income->people)
            ->toHaveCount(1)
            ->pluck('id')->toArray()->toEqualCanonicalizing([
                $secondary->id,
            ]);
    });

    it('assigns to primary when percentage is 100', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create([
            'investment_income' => 1000.00,
        ]));
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->split(100);

        expect($income->primary_income_split)->toBe(100);

        expect($income->people)
            ->toHaveCount(1)
            ->pluck('id')->toArray()->toEqualCanonicalizing([
                $primary->id,
            ]);
    });

    it('assigns to secondary when percentage is 0', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create([
            'investment_income' => 1000.00,
        ]));
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->split(0);

        expect($income->primary_income_split)->toBe(0);

        expect($income->people)
            ->toHaveCount(1)
            ->pluck('id')->toArray()->toEqualCanonicalizing([
                $secondary->id,
            ]);
    });

    it('splits between the correct people when there are orphans', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create([
            'investment_income' => 1000.00,
        ]));
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondaryOrphan = $application->people()->save(Person::factory()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->split(0);

        expect($income->primary_income_split)->toBe(0);

        expect($income->people)
            ->toHaveCount(1)
            ->pluck('id')->toArray()->toEqualCanonicalizing([
                $secondary->id,
            ]);
    });
});

describe('IncomeSplit::assignToPrimary()', function () {
    it('removes the secondary person from the income', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->assignToPrimary();

        expect($income->primary_income_split)->toBe(100);

        expect($income->people->pluck('id')->toArray())->toEqualCanonicalizing([
            $primary->id,
        ]);
    });

    it('removes to secondary person even when theres no primary person', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->assignToPrimary();

        expect($income->primary_income_split)->toBe(100);

        expect($income->people)->toBeEmpty();
    });
});

describe('IncomeSplit::assignToSecondary()', function () {
    it('removes the primary person from the income', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        IncomeSplit::make($income)->assignToSecondary();

        expect($income->primary_income_split)->toBe(0);

        expect($income->people->pluck('id')->toArray())->toEqualCanonicalizing([
            $secondary->id,
        ]);
    });

    it('removes to primary person even when theres no secondary person', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $primary = $application->people()->save(Person::factory()->applicant()->create());

        IncomeSplit::make($income)->assignToSecondary();

        expect($income->primary_income_split)->toBe(0);

        expect($income->people)->toBeEmpty();
    });
});

describe('IncomeSplit::isSplit()', function () {
    it('is split when the percentage is between 0 and 100', function ($split, $expected) {
        $income = Income::factory()->create([
            'primary_income_split' => $split,
        ]);

        expect(IncomeSplit::make($income)->isSplit())->toBe($expected);
    })->with([
        [100, false],
        [0, false],
        [99, true],
        [1, true],
    ]);
});

describe('IncomeSplit::secondarySplit()', function () {
    it('returns the secondary split', function () {
        $income = Income::factory()->create([
            'primary_income_split' => 30,
        ]);

        expect(IncomeSplit::make($income)->secondarySplit())->toBe(70);
    });
});

describe('IncomeSplit::primarySplit()', function () {
    it('returns the primary split', function () {
        $income = Income::factory()->create([
            'primary_income_split' => 30,
        ]);

        expect(IncomeSplit::make($income)->primarySplit())->toBe(30);
    });
});
