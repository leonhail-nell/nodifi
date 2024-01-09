<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualApplicant;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the individual applicant', function () {
    expect(IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray())
        ->toMatchSnapshot();
});

it('should return correct bool for bo flag if person is beneficial owner', function () {
    $individual = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();
    $isBeneficialOwner = ($this->application->getPrimaryPerson()->first()->isBeneficialOwner()) ? YesNo::yes() : YesNo::no();

    expect((string) $isBeneficialOwner)->toBe($individual['bo_flag']);
});

it('returns financial statement', function () {
    $company = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($company)->toHaveKey('financial_statement');
});

it('should not return employment if not trustee or partner', function () {
    $director = IndividualApplicant::fromPerson($this->application->getPrimaryPerson())->toArray();

    expect($this->application->getPrimaryPerson()->isDirector())->toBeTrue();

    $this->assertArrayNotHasKey('employment', $director);
});

it('should return employment if trustee or partner', function () {
    $trustee = IndividualApplicant::fromPerson($this->application->people->first->isTrustee())->toArray();
    $partner = IndividualApplicant::fromPerson($this->application->people->first->isPartner())->toArray();

    expect($trustee)->toHaveKey('employment');
    expect($partner)->toHaveKey('employment');
});
