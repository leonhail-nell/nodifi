<?php

declare(strict_types=1);

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Licence;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceClass;
use App\Lenders\Integrations\FinanceOne\Enum\LicenceType;
use Illuminate\Support\Arr;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-FinanceOne', 'Lenders-FinanceOne-Mapping');

it('correctly maps licence', function () {
    $licence = Licence::fromPerson($this->application->primaryApplicant())->toArray();

    expect(
        Arr::except(
            $licence,
            ['marineLicences']
        )
    )->toMatchSnapshot();
});

it('includes special restrictions details if has special restrictions', function () {
    $this->application->primaryApplicant()->update([
        'lender' => [
            'financeOne' => [
                'driversLicenceSpecialRestrictionDetails' => 'A brief detail',
                'driversLicenceHasSpecialRestriction' => true,
                'driversLicenceClass' => LicenceClass::personalWatercraft(),
                'driversLicenceType' => LicenceType::learner(),
                'otherHasCircumstancesChanging' => false,
                'otherChangeInformation' => 'Sample details',
                'creditHistory' => 'A brief history',
                'isExistingClient' => false,
            ],
        ],
    ]);

    $licence = Licence::fromPerson($this->application->primaryApplicant())->toArray();

    expect($licence['hasSpecialRestrictions'])->toBeTrue();
    expect($licence)->toHaveKey('specialRestrictionsDetails');
});

it('excludes special restrictions details if has no special restrictions', function () {
    $this->application->primaryApplicant()->update([
        'lender' => [
            'financeOne' => [
                'driversLicenceSpecialRestrictionDetails' => 'A brief detail',
                'driversLicenceHasSpecialRestriction' => false,
                'driversLicenceClass' => LicenceClass::personalWatercraft(),
                'driversLicenceType' => LicenceType::learner(),
                'otherHasCircumstancesChanging' => false,
                'otherChangeInformation' => 'Sample details',
                'creditHistory' => 'A brief history',
                'isExistingClient' => false,
            ],
        ],
    ]);

    $licence = Licence::fromPerson($this->application->primaryApplicant())->toArray();

    expect($licence['hasSpecialRestrictions'])->toBeFalse();
    $this->assertArrayNotHasKey('specialRestrictionsDetails', $licence);
});
