<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\CreateOrUpdatePersonIncome;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(CreateOrUpdatePersonIncome::class);

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->resolveActor('user'),
    ]);

    AddApplicationPart::make($this->application)
        ->add(
            $this->person = Person::factory()->create()
        )
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();
});

describe(CreateOrUpdatePersonIncome::class, function () {
    it('creates the person income when it does not exist', function () {
        $income = $this->action->__invoke(
            person: $this->person,
            kind: Kinds\Income::PAYGEmployment(),
            situation: IncomeSituation::current(),
        );

        expect($income)
            ->kind_id->toBe(Kinds\Income::PAYGEmployment()->value)
            ->income_situation->toBe(IncomeSituation::current()->value)
            ->application_id->toBe($this->application->id);

        expect($this->person->refresh()->incomes)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($income->id);
    });

    it('updates the person income when it already exists', function () {
        $this->person->incomes()
            ->save($income = Income::factory()
                ->secondaryPaygEmployment()
                ->for($this->application)
                ->create()
            );

        $this->action->__invoke(
            person: $this->person,
            kind: Kinds\Income::PAYGEmployment(),
            situation: IncomeSituation::current(),
            income: $income
        );

        expect($income->refresh())
            ->kind_id->toBe(Kinds\Income::PAYGEmployment()->value)
            ->income_situation->toBe(IncomeSituation::current()->value)
            ->application_id->toBe($this->application->id);

        expect($this->person->refresh()->incomes)
            ->toHaveCount(1)
            ->first()
            ->id->toBe($income->id);
    });

    it('updates any primary incomes from primary to secondary when creating a new primary', function () {
        $this->person->incomes()
            ->save($income = Income::factory()
                ->currentPaygEmployment()
                ->for($this->application)
                ->create()
            );

        $newIncome = $this->action->__invoke(
            person: $this->person,
            kind: Kinds\Income::selfEmployed(),
            situation: IncomeSituation::current(),
        );

        expect($newIncome)
            ->kind_id->toBe(Kinds\Income::selfEmployed()->value)
            ->income_situation->toBe(IncomeSituation::current()->value)
            ->application_id->toBe($this->application->id);

        expect($income->refresh())
            ->kind_id->toBe(Kinds\Income::PAYGEmployment()->value)
            ->income_situation->toBe(IncomeSituation::secondary()->value)
            ->application_id->toBe($this->application->id);

        expect($this->person->refresh()->incomes)
            ->toHaveCount(2);
    });

    it('updates any primary incomes from primary to secondary when updating an existing income to primary', function () {
        $this->person->incomes()
            ->save($primaryIncome = Income::factory()
                ->currentPaygEmployment()
                ->for($this->application)
                ->create()
            );

        $this->person->incomes()
            ->save($anotherPrimaryIncome = Income::factory()
                ->currentCompanyDirectorIncome()
                ->for($this->application)
                ->create()
            );

        $this->person->incomes()
            ->save($income = Income::factory()
                ->secondarySelfEmployed()
                ->for($this->application)
                ->create()
            );

        $this->action->__invoke(
            person: $this->person,
            kind: Kinds\Income::selfEmployed(),
            situation: IncomeSituation::current(),
            income: $income
        );

        expect($primaryIncome->refresh())
            ->kind_id->toBe(Kinds\Income::PAYGEmployment()->value)
            ->income_situation->toBe(IncomeSituation::secondary()->value)
            ->application_id->toBe($this->application->id);

        expect($anotherPrimaryIncome->refresh())
            ->kind_id->toBe(Kinds\Income::companyDirector()->value)
            ->income_situation->toBe(IncomeSituation::secondary()->value)
            ->application_id->toBe($this->application->id);

        expect($income->refresh())
            ->kind_id->toBe(Kinds\Income::selfEmployed()->value)
            ->income_situation->toBe(IncomeSituation::current()->value)
            ->application_id->toBe($this->application->id);

        expect($this->person->refresh()->incomes)
            ->toHaveCount(3);
    });
});
