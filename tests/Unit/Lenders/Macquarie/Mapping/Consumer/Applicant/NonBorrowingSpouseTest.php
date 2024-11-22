<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\IndividualApplicant;
use App\Lenders\Integrations\Macquarie\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationType;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps nbs application', function () {
    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ])->save();

    $this->application->people->filter->isNonPrimaryApplicant()->first()->delete();

    $nbsApplicants = collect($this->application->people()->get())->map(function ($person) {
        return IndividualApplicant::fromPerson($person)->toArray();
    });

    expect($nbsApplicants)->toMatchSnapshot();
});

it('returns financial income only if non primary applicant', function () {
    collect($this->application->people->reject->isNonPrimaryApplicant())->map(function ($person) {
        $applicant = IndividualApplicant::fromPerson($person)->toArray();

        if ($person->isNonBorrower()) {
            expect($applicant['financial_statement']['financial_income'])->not->toBeEmpty();
            expect($applicant['financial_statement']['financial_expense'])->toBeEmpty();
            expect($applicant['financial_statement']['financial_assets'])->toBeEmpty();
            expect($applicant['financial_statement']['financial_liabilities'])->toBeEmpty();
        } else {
            expect($applicant['financial_statement']['financial_income'])->not->toBeEmpty();
            expect($applicant['financial_statement']['financial_expense'])->not->toBeEmpty();
            expect($applicant['financial_statement']['financial_assets'])->not->toBeEmpty();
            expect($applicant['financial_statement']['financial_liabilities'])->not->toBeEmpty();
        }

        return $applicant;
    });
});

it('returns correct individual applicant type', function () {
    collect($this->application->people->reject->isNonPrimaryApplicant())->map(function ($person) {
        $applicant = IndividualApplicant::fromPerson($person)->toArray();

        if ($person->isNonBorrower()) {
            expect(ApplicantType::nonBorrowerSpouse()->value)->toBe($applicant['individual_applicant_type']);
        } else {
            expect(ApplicantType::individual()->value)->toBe($applicant['individual_applicant_type']);
        }

        return $applicant;
    });
});
