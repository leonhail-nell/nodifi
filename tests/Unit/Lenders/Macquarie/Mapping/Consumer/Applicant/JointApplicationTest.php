<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer\IndividualApplicant;
use App\Lenders\Integrations\Macquarie\Enum\ApplicantType;
use Tests\Unit\Lenders\Macquarie\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps each joint individual applicant', function () {
    $jointApplicants = collect($this->application->people->reject->isNonBorrower())->map(function ($person) {
        return IndividualApplicant::fromPerson($person)->toArray();
    });

    expect($jointApplicants)->toMatchSnapshot();
});

it('returns financial income only if non primary applicant', function () {
    collect($this->application->people->reject->isNonBorrower())->map(function ($person) {

        $applicant = IndividualApplicant::fromPerson($person)->toArray();

        if ($person->isNonPrimaryApplicant()) {
            expect($applicant['financial_statement']['financial_income'])->not->toBeNull();
            expect($applicant['financial_statement']['financial_expense'])->toBeNull();
            expect($applicant['financial_statement']['financial_assets'])->toBeNull();
            expect($applicant['financial_statement']['financial_liabilities'])->toBeNull();
        } else {
            expect($applicant['financial_statement']['financial_income'])->not->toBeNull();
            expect($applicant['financial_statement']['financial_expense'])->not->toBeNull();
            expect($applicant['financial_statement']['financial_assets'])->not->toBeNull();
            expect($applicant['financial_statement']['financial_liabilities'])->not->toBeNull();
        }

        return $applicant;
    });
});

it('returns correct individual applicant type', function () {
    collect($this->application->people->reject->isNonBorrower())->map(function ($person) {

        $applicant = IndividualApplicant::fromPerson($person)->toArray();

        expect(ApplicantType::individual()->value)->toBe($applicant['individual_applicant_type']);

        return $applicant;
    });
});
