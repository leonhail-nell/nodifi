<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\IndividualTrustee;
use App\Lenders\Integrations\Macquarie\Enum\TrustType;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the trust applicant', function () {
    expect(IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray())
        ->toMatchSnapshot();
});

it('returns individual trustee object', function () {
    $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($company['individual_trustee'])->not->toBeEmpty();
});

it('correctly returns value of lender specific field', function () {
    $this->application->primaryBusiness()->update([
        'lender' => [
            'macquarie' => [
                'organisationType' => TrustType::tradingTrust(),
            ],
        ],
    ]);

    $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($company['organisation_type'])->toBe(TrustType::tradingTrust()->value);
});

it('does not return company trustee', function () {
    $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    $this->assertArrayNotHasKey('company_trustee', $company);
});

it('should return trust beneficiaries', function () {
    $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($company['beneficiaries'][0])->not->toBeEmpty();
});

it('returns primary person as beneficiaries', function () {
    $company = IndividualTrustee::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($this->application->getPrimaryPerson()->lender->macquarie->name)->toBe($company['beneficiaries'][0]['name']);
});
