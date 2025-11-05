<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\ApplicantNccp\HowTheApplicantProposeToRepayTheLoan;
use App\Lenders\Integrations\Pepper\Enum\ApplicantNccp\LoanRepaymentMethod;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('maps when the applicant is planning to retire', function () {
    $person = Person::factory()->create([
        'lender_pepper_is_planning_to_retire' => true,
        'lender_pepper_response' => LoanRepaymentMethod::coApplicantsIncome()->value,
        'lender_pepper_details' => 'Foo bar baz',
    ]);

    expect(HowTheApplicantProposeToRepayTheLoan::fromModel($person)->toArray())
        ->response->toBe(LoanRepaymentMethod::coApplicantsIncome()->value)
        ->details->toBeNull();
});

it('maps when the applicant is planning to retire for "other" reasons', function () {
    $person = Person::factory()->create([
        'lender_pepper_is_planning_to_retire' => true,
        'lender_pepper_response' => LoanRepaymentMethod::other()->value,
        'lender_pepper_details' => 'Foo bar baz',
    ]);

    expect(HowTheApplicantProposeToRepayTheLoan::fromModel($person)->toArray())
        ->response->toBe(LoanRepaymentMethod::other()->value)
        ->details->toBe('Foo bar baz');
});

it('maps when the applicant is not planning to retire', function () {
    $person = Person::factory()->create([
        'lender_pepper_is_planning_to_retire' => false,
        'lender_pepper_response' => LoanRepaymentMethod::coApplicantsIncome()->value,
        'lender_pepper_details' => 'Foo bar baz',
    ]);

    expect(HowTheApplicantProposeToRepayTheLoan::fromModel($person))
        ->toBeNull();
});

it('maps when we do not know how the applicant has responded to the question', function () {
    $person = Person::factory()->create([
        'lender_pepper_is_planning_to_retire' => true,
        'lender_pepper_response' => null,
        'lender_pepper_details' => 'Foo bar baz',
    ]);

    expect(HowTheApplicantProposeToRepayTheLoan::fromModel($person))
        ->toBeNull();
});
