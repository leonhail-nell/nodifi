<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\CompanyPartner;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('should return trust beneficiaries', function () {
    $company = CompanyPartner::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($company['beneficiaries'][0])->not->toBeEmpty();
});

it('returns primary person as beneficiaries', function () {
    $company = CompanyPartner::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($this->application->getPrimaryPerson()->lender->macquarie->name)->toBe($company['beneficiaries'][0]['name']);
});
