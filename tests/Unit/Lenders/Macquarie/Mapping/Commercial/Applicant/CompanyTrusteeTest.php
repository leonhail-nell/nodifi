<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\CompanyTrustee;
use App\Nodifi\Enum\Values\ApplicationType;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the trust applicant', function () {
    expect(CompanyTrustee::fromBusiness($this->application->businesses->first->isTrust())->toArray())
        ->toMatchSnapshot();
});

it('returns beneficiaries and company trusteee', function () {
    $company = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($company['beneficiaries'][0])->not->toBeEmpty();
    expect($company['company_trustee'])->not->toBeEmpty();
});

it('returns company trustee if application is commercial trust company trustee', function () {
    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::commercialTrustCompanyTrustee(),
    ])->save();

    $company = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($this->application->calculation->application_type)->toEqual(ApplicationType::commercialTrustCompanyTrustee()->value);
    expect($company['company_trustee'])->not->toBeEmpty();
    $this->assertArrayNotHasKey('individual_trustee', $company);
});

it('should return correct digit count for accountant phone', function () {
    $company = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect(strlen($company['company_trustee'][0]['accountant_contact_phone']))->toEqual(10);
});

it('returns primary person as beneficiaries', function () {
    $company = CompanyTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($this->application->getPrimaryPerson()->lender->macquarie->name)->toBe($company['beneficiaries'][0]['name']);
});
