<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\AdditionalIndividualApplicant\Addresses as AdditionaIndvidualAddresses;
use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\PrimaryIndividualApplicant\Addresses as PrimaryIndividualAddresses;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('correctly maps an address for primary individual applicant', function () {
    expect(
        Arr::except(
            PrimaryIndividualAddresses::fromModel($this->application->getPrimaryPerson())->toArray(),
            ['currentAddress.addressId', 'previousAddress.0.addressId']
        )
    )->toMatchSnapshot();
});

it('correctly maps an address for additional individual applicant', function () {
    expect(
        Arr::except(
            AdditionaIndvidualAddresses::fromModel($this->application->people->first->isNonPrimaryApplicant())->toArray(),
            ['currentAddress.addressId', 'previousAddress.0.addressId']
        )
    )->toMatchSnapshot();
});
