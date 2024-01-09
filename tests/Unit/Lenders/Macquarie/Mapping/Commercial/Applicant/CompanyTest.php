<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial\Applicant\Company;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use Tests\Unit\Lenders\Macquarie\Commercial\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Macquarie', 'Lenders-Macquarie-Mapping');

it('correctly maps the company', function () {
    expect(Company::fromBusiness($this->application->primaryBusiness())->toArray())
        ->toMatchSnapshot();
});
it('can have beneficial owners', function () {
    $company = Company::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($company)->toHaveKey('beneficial_owners');
});
it('can have business persons', function () {
    $company = Company::fromBusiness($this->application->primaryBusiness())->toArray();

    expect($company)->toHaveKey('business_persons');
});
it('should return is proprietary company as yes or no', function () {
    $company = Company::fromBusiness($this->application->primaryBusiness());

    expect($company->isProprietaryCompany)->toBeInstanceOf(YesNo::class);
});
