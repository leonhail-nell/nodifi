<?php

declare(strict_types=1);

use App\ApplicationForms\People\Actions\RemovePersonFromLoan;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('fails if the person is not related to an application', function () {
    (new RemovePersonFromLoan())->__invoke(Person::factory()->create());
})->expectException(ValidationException::class);

it('fails if the application has no loan', function () {
    $person = Person::factory()->withApplication()->create();

    expect(fn () => (new RemovePersonFromLoan())->__invoke($person))
        ->toThrow(ValidationException::class, "Person `{$person->id}` is not an applicant or non-borrowing spouse.");
});

it('cannot remove someone who is not an applicant or non borrowing spouse', function () {
    $person = Person::factory()->director()->create();

    expect(fn () => (new RemovePersonFromLoan())->__invoke($person))
        ->toThrow(ValidationException::class, "Person `{$person->id}` is not an applicant or non-borrowing spouse.");
});

it('removes a person from the loan', function () {
    $application = Application::factory()->consumerJoint()->create();

    $person = $application->primaryApplicant();

    (new RemovePersonFromLoan())->__invoke($person);

    expect($person->refresh()->parentParts)
        ->toHaveCount(0);
});

it('cannot remove person if they are a single applicant', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $person = $application->primaryApplicant();

    expect(fn () => (new RemovePersonFromLoan())->__invoke($person))
        ->toThrow(ValidationException::class, 'Cannot remove person as they are the only applicant on this application.');
});

it('removes non borrowing spouse', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();

    $person = $application->people()->get()->filter->isNonBorrower()->first();

    (new RemovePersonFromLoan())->__invoke($person);

    expect($application->people()->get()->filter->isNonBorrower())
        ->toHaveCount(0);
});

it('removes a person from the loan and makes the applicant primary', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerJoint()->create();

    $primaryApplicant = $application->primaryApplicant();

    (new RemovePersonFromLoan())->__invoke($primaryApplicant);

    $parts = $application->parts->filter->isApplicant();

    expect($parts)->toHaveCount(1);
    expect($parts->first()->priority)->toBe(1);
});

it('removes a correct person from the application', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->consumerJoint()->create();

    $primaryApplicant = $application->primaryApplicant();
    $secondaryPerson = $application->secondaryPerson();

    (new RemovePersonFromLoan())->__invoke($primaryApplicant);

    $parts = $application->parts->filter->isApplicant();

    expect($parts)->toHaveCount(1);
    expect($primaryApplicant->parentParts()->first())->toBeNull();
    expect($parts->pluck('id')->toArray())->toContain($secondaryPerson->parentParts()->first()->id);
});

it('can remove a NBS from a sole trader application', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->commercialSoleTrader()->create();

    $primaryApplicant = $application->primaryApplicant();

    AddApplicationPart::make($application)
        ->add($nbs = Person::create())
        ->toLoan()
        ->as(Part::nonBorrowingSpouse())
        ->save();

    (new RemovePersonFromLoan())->__invoke($nbs);

    expect($application->parts)->toHaveCount(1);
    expect($nbs->parentParts()->first())->toBeNull();
});

it('cannot remove a person from a business application', function () {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()->commercialEntity()->create();

    AddApplicationPart::make($application)
        ->add($nbs = Person::create())
        ->toLoan()
        ->as(Part::nonBorrowingSpouse())
        ->save();

    (new RemovePersonFromLoan())->__invoke($nbs);
})->throws(ValidationException::class);
