<?php

declare(strict_types=1);

use App\ApplicationForms\People\Actions\ReattachPersonToLoan;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\PartTree\PartTree;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('fails if the person is not related to an application', function () {
    (new ReattachPersonToLoan())->__invoke(Person::factory()->create());
})->expectException(RuntimeException::class);

it('fails if the application has no loan', function () {
    (new ReattachPersonToLoan())->__invoke(Person::factory()->withApplication()->create());
})->expectException(RuntimeException::class);

it('fails if the new role is invalid', function () {
    $application = Application::factory()->consumerIndividualNbs()->create();

    $person = $application->primaryApplicant();

    (new ReattachPersonToLoan())->__invoke($person, Part::specialPurposeVehicle());
})->expectException(RuntimeException::class);

it('fails if the reattaching would result in more than two people on the loan', function () {
    $application = Application::factory()->consumerJoint()->create();

    $person = $application->people()->save(Person::factory()->make());

    (new ReattachPersonToLoan())->__invoke($person, Part::applicant());
})->expectException(RuntimeException::class);

it('noop if the person is already attached as the given role', function () {
    $application = Application::factory()->consumerJoint()->create();

    $person = $application->primaryApplicant();

    (new ReattachPersonToLoan())->__invoke($person, Part::applicant());

    expect($person->refresh()->parentParts)
        ->toHaveCount(1)
        ->first()->kind_type->toBe(Part::applicant());
});

it('removes a person from the loan', function () {
    $application = Application::factory()->consumerJoint()->create();

    $person = $application->primaryApplicant();

    (new ReattachPersonToLoan())->__invoke($person);

    expect($person->refresh()->parentParts)
        ->toHaveCount(0);
});

it('changes the persons role on a loan', function () {
    $application = Application::factory()->consumerJoint()->create();

    $person = $application->primaryApplicant();

    (new ReattachPersonToLoan())->__invoke($person, Part::nonBorrowingSpouse());

    expect($person->refresh()->parentParts)
        ->toHaveCount(1)
        ->first()->kind_type->toBe(Part::nonBorrowingSpouse());
});

it('removes a person from the loan and detaches living expense', function () {
    $application = Application::factory()->consumerJoint()->create();

    $person = $application->primaryApplicant();

    FinancialObject::from(Expense::factory()->livingExpenses()->create())
        ->attachParties(PartTree::make($application)->people());

    expect($person->expenses->first->isLivingExpense()?->exists)
        ->toBeTrue();

    (new ReattachPersonToLoan())->__invoke($person);

    expect($person->refresh()->expenses->first->isLivingExpense()?->exists)
        ->toBeFalsy();
});

it('changes the persons role on a loan and keeps living expense attached', function () {
    $application = Application::factory()->consumerJoint()->create();

    $person = $application->primaryApplicant();

    FinancialObject::from(Expense::factory()->livingExpenses()->create())
        ->attachParties(PartTree::make($application)->people());

    (new ReattachPersonToLoan())->__invoke($person, Part::nonBorrowingSpouse());

    expect($person->refresh()->expenses->first->isLivingExpense()?->exists)
        ->toBeTrue();
});

it('changes the persons role to non borrowing spouse and updates remaining applicant priority', function () {
    $application = Application::factory()->consumerJoint()->create();

    $person = $application->primaryApplicant();
    $secondaryPersonParentPart = $application->people->filter->isSecondaryPerson()->first()->parentParts()->first();

    (new ReattachPersonToLoan())->__invoke($person, Part::nonBorrowingSpouse());

    expect($secondaryPersonParentPart->refresh()->priority)
        ->toBe(1);

    expect($person->refresh()->parentParts)
        ->toHaveCount(1)
        ->first()->kind_type->toBe(Part::nonBorrowingSpouse());
});
