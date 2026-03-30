<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociatePersonApplicants::class, function () {
    it('associates person applicants', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($traveler->getApplication()->people()->where([
            'kind_id' => '4-2',
            'first_name' => 'Kick',
            'last_name' => 'Butt',
            'marital_status' => 'Single',
            'date_of_birth' => '1991-08-10',
            'number_of_dependants' => 2,
            'age_of_dependants' => '7,6',
            'mobile_phone' => '0419845874',
            'email' => 'elliot.bloem+2@nodifi.com.au',
            'gender' => 'Other',
        ])->whereHas('parentParts', fn (Builder $q) => $q->where([
            'priority' => 1,
            'kind_id' => '3-2',
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->exists())->toBeTrue();
    });

    it('associates proof of identity', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($traveler->getApplication()->people()->where([
            'kind_id' => '4-2',
            'medicare_number' => '1234567891',
            'drivers_licence_number' => 'BT12234',
            'drivers_licence_state' => 'South Australia',
            'drivers_licence_card_number' => null,
            'drivers_licence_expiry' => '2023-11-03',
            'passport_number' => '987665',
            'passport_expiry' => '2022-09-07',
        ])->whereHas('parentParts', fn (Builder $q) => $q->where([
            'priority' => 1,
            'kind_id' => '3-2',
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->exists())->toBeTrue();
    });

    it('correctly sets applicant parts', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/multiple-person-applicants')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($application->people()->count())->toBe(3);

        expect($application->people()->where([
            'first_name' => 'Elliot',
            'last_name' => 'Bloem',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-2',
            'priority' => 1,
        ]))->exists())->toBeTrue();

        expect($application->people()->where([
            'first_name' => 'Anjelica',
            'last_name' => 'Bloem',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-6',
            'priority' => 2,
        ]))->exists())->toBeTrue();

        expect($application->people()->where([
            'first_name' => 'Testing',
            'last_name' => 'Test',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => null,
            'priority' => 3,
        ]))->doesntExist())->toBeTrue();
    });

    it('correctly sorts applicants by primary when out of order', function () {
        $package = $this->fixture('lixi/package/engagement-12154-asset-finance');

        Arr::set($package, 'Package.Content.Application.PersonApplicant.0.@PrimaryApplicant', 'No');
        Arr::set($package, 'Package.Content.Application.PersonApplicant.1.@PrimaryApplicant', 'Yes');

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($package));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($application->people()->count())->toBe(2);

        expect($application->people()->where([
            'first_name' => 'Jimina',
            'last_name' => 'McJimble',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-2',
            'priority' => 1,
        ]))->exists())->toBeTrue();

        expect($application->people()->where([
            'first_name' => 'Jimmy',
            'last_name' => 'McJimble',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-6',
            'priority' => 2,
        ]))->exists())->toBeTrue();
    });

    it('picks the first applicant when nobody is primary', function () {
        $package = $this->fixture('lixi/package/multiple-person-applicants');

        shuffle($package['Package']['Content']['Application']['PersonApplicant']);

        [$first, $second, $third] = Arr::get($package, 'Package.Content.Application.PersonApplicant');

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($package));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($application->people()->count())->toBe(3);

        expect($application->people()->where([
            'first_name' => $first['PersonName']['@FirstName'],
            'last_name' => $first['PersonName']['@Surname'],
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-2',
            'priority' => 1,
        ]))->exists())->toBeTrue();

        expect($application->people()->where([
            'first_name' => $second['PersonName']['@FirstName'],
            'last_name' => $second['PersonName']['@Surname'],
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-6',
            'priority' => 2,
        ]))->exists())->toBeTrue();

        expect($application->people()->where([
            'first_name' => $third['PersonName']['@FirstName'],
            'last_name' => $third['PersonName']['@Surname'],
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => null,
            'priority' => 3,
        ]))->doesntExist())->toBeTrue();
    });

    it('assigns second person applicant as applicant on commercial application', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan(['finance_for_business_purposes' => 'Yes'])->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/multiple-person-applicants')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($application->people()->where([
            'first_name' => 'Elliot',
            'last_name' => 'Bloem',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-2',
            'priority' => 1,
        ]))->exists())->toBeTrue();

        expect($application->people()->where([
            'first_name' => 'Anjelica',
            'last_name' => 'Bloem',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-2',
            'priority' => 2,
        ]))->exists())->toBeTrue();
    });

    it('assigns second person applicant as non-borrowing spouse on consumer application', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan(['finance_for_business_purposes' => 'No'])->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/multiple-person-applicants')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($application->people()->where([
            'first_name' => 'Anjelica',
            'last_name' => 'Bloem',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'kind_id' => '3-6',
            'priority' => 2,
        ]))->exists())->toBeTrue();
    });

    it('creates financial scorecard for all person roots with a SPV + Applicant part kind', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/multiple-person-applicants')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        // All person applicants with a part kind should have a scorecard
        $primaryApplicant = $application->people()->where([
            'first_name' => 'Elliot',
            'last_name' => 'Bloem',
        ])->first();

        $nonBorrowingSpouse = $application->people()->where([
            'first_name' => 'Anjelica',
            'last_name' => 'Bloem',
        ])->first();

        $thirdPerson = $application->people()->where([
            'first_name' => 'Testing',
            'last_name' => 'Test',
        ])->first();

        expect($primaryApplicant->calculators()->financialScorecards()->count())->toBe(1)
            ->and($primaryApplicant->calculators()->financialScorecards()->first())
            ->type->toBe(CalculatorType::FinancialScorecard)
            ->application_id->toBe($application->id);

        expect($nonBorrowingSpouse->calculators()->financialScorecards()->count())->toBe(0);

        // Person without a part kind should not have a scorecard
        expect($thirdPerson->calculators()->financialScorecards()->count())->toBe(0);
    });

    it('merges sole trader data into person applicant when beneficial owner matches', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/sole-trader-related-company')));

        // Pre-create address for the sole trader's primary business location
        $address = $application->addresses()
            ->save(Address::factory()->make());

        $traveler->setFamResource('Address_15255757', $address->getKey());

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($application->people()->firstWhere([
            'first_name' => 'Some',
            'last_name' => 'Guy',
        ]))
            ->not->toBeNull()
            ->is_sole_trader->toBeTrue()
            ->primary_business_location_id->toBe((int) $address->getKey());
    });

    it('merges sole trader data without address when address not in FAM resources', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/sole-trader-related-company')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        expect($application->people()->firstWhere([
            'first_name' => 'Some',
            'last_name' => 'Guy',
        ]))
            ->not->toBeNull()
            ->is_sole_trader->toBeTrue()
            ->primary_business_location_id->toBeNull();
    });
});
