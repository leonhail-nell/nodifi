<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\Enum\BeneficiaryType;
use App\Lenders\Integrations\Macquarie\Enum\LicenceType;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Database\Seeders\Tests\MacquarieCommercialApplicationTestSeeder;
use Illuminate\Support\Facades\Date;
use Tests\Unit\Lenders\Macquarie\Acceptance\ActualSubmission;

uses(ActualSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Macquarie');

beforeEach(function () {
    $this->seed(MacquarieCommercialApplicationTestSeeder::class);

    $this->application = Application::firstWhere('guid', MacquarieCommercialApplicationTestSeeder::APPLICATION_SECURED_MACQUARIE);
});

it('can submit motor vehicle as solve trader with abn', function () {
    $this->setupFake('it_can_submit_motor_vehicle_as_solve_trader_with_abn');

    $purchase = $this->application->purchases->first();

    expect($purchase->condition)->toBe((string) Condition::new());
    expect($this->application->loan->sale_type)->toBe((string) SaleType::dealer());
    expect($purchase->payout_amount)->toEqual(1000.0);
    expect($purchase->trade_in_amount)->toEqual(550.0);
    expect($purchase->cash_deposit)->toEqual(200.0);

    $this->it_submits_the_application($this->application);
});

it('can submit motor vehicle as solve trader without abn', function () {
    $this->setupFake('it_can_submit_motor_vehicle_as_solve_trader_without_abn');

    $purchase = $this->application->purchases->first();
    $loan = $this->application->loan;
    $loan->update([
        'sale_type' => (string) SaleType::privateSale(),
    ]);

    expect($purchase->condition)->toBe((string) Condition::new());
    expect($loan->sale_type)->toBe((string) SaleType::privateSale());

    expect($loan->lender_submission_fields->balloon)->toEqual(Money::make(3000));
    expect($purchase->payout_amount)->toEqual(1000.0);
    expect($purchase->trade_in_amount)->toEqual(550.0);
    expect($purchase->cash_deposit)->toEqual(200.0);

    expect($this->application->assets->first())->not->toBeEmpty();
    expect($this->application->assets->first()->liabilities)->not->toBeEmpty();

    $this->it_submits_the_application($this->application);
});

it('can submit partnership application with two partners', function () {
    $this->setupFake('it_can_submit_partnership_application_with_two_partners');

    $this->application->primaryBusiness()->update([
        'kind_id' => (string) BusinessKind::partnership(),
    ]);

    $calculation = $this->application->calculation;
    $calculation->application_type = (string) ApplicationType::commercialPartnership();
    $calculation->save();

    $partnerPerson = $this->application->people()->save(
        Person::factory()->primaryPerson()->create([
            'date_of_birth' => Date::parse('1986-11-10'),
            'mobile_phone' => '0413688492',
            'lender' => [
                'macquarie' => [
                    'otherHasCircumstancesChanging' => true,
                    'driversLicenceType' => LicenceType::full(),
                    'beneficiaryType' => BeneficiaryType::class(),
                    'name' => 'Christopher John',
                ],
            ],
        ])
    );

    // Addresses
    $currentAddress = $this->application->addresses()->save(
        Address::factory()->business()->create()
    );

    $currentOccupancy = $partnerPerson->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->current()->create([
            'start_date' => Date::parse('2010-01-01'),
        ])
    );

    $currentOccupancy->application()->associate($this->application);
    $currentAddress->occupancies()->save($currentOccupancy);

    $liability2 = $partnerPerson->liabilities()->save(
        Liability::factory()->mortgageInvestment()->create([
            'interest_rate' => 4.75,
            'to_be_paid_out' => 'Yes',
            'financial_institution' => 'AMP',
        ])
    );

    $asset = $partnerPerson->assets()->save(
        Asset::factory()->investmentProperty()->create([
            'application_id' => $this->application->id,
        ])
    );

    $asset->liabilities()->attach($liability2);
    $asset->save();

    // Partner Income
    $partnerPerson->incomes()->save(
        $partnerIncome = Income::factory()->selfEmployedCompany()->create([
            'abn' => '85661663681',
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2011-08-01',
        ])
    )->application()->associate($this->application)->save();

    $currentAddress->incomes()->save($partnerIncome);

    $part = $this->application->parts()->save(
        Part::factory()->partner()->make()
    );
    $part->parent()->associate($this->application->primaryBusiness());
    $part->child()->associate($partnerPerson);
    $part->save();

    expect($this->application->people->filter->isPartner()->count())->toEqual(2);
    expect($this->application->assets->first())->not->toBeEmpty();
    expect($this->application->assets->first()->liabilities)->not->toBeEmpty();

    $this->it_submits_the_application($this->application);
});

it('can submit partnership application with company partner', function () {
    $this->setupFake('it_can_submit_partnership_application_with_company_partner');

    $business = $this->application->primaryBusiness();
    $business->update([
        'kind_id' => (string) BusinessKind::partnership(),
    ]);

    $calculation = $this->application->calculation;
    $calculation->application_type = (string) ApplicationType::commercialPartnership();
    $calculation->save();

    $individualPart = $this->application->parts->where('kind_id', PartKind::partner()->value)->first()->child_partable_id;

    Person::find($individualPart)->delete();

    $director = $this->application->people->first->isDirector();

    $part = $this->application->parts()->save(
        Part::factory()->guarantor()->make()
    );
    $part->parent()->associate($business);
    $part->child()->associate($director);
    $part->save();

    $this->it_submits_the_application($this->application);
});

it('can submit trust company with trustee directors', function () {
    $this->setupFake('it_can_submit_trust_company_with_trustee_directors');

    $business = $this->application->primaryBusiness();
    $business->update([
        'kind_id' => (string) BusinessKind::trust(),
    ]);

    $calculation = $this->application->calculation;
    $calculation->application_type = (string) ApplicationType::commercialTrustCompanyTrustee();
    $calculation->save();

    $this->application->purchases->first()->update([
        'condition' => Condition::used(),
    ]);

    $this->it_submits_the_application($this->application);
});

it('can submit trust with individual trustee', function () {
    $this->setupFake('it_can_submit_trust_with_individual_trustee');

    $business = $this->application->primaryBusiness();
    $business->update([
        'kind_id' => (string) BusinessKind::trust(),
    ]);

    $calculation = $this->application->calculation;
    $calculation->application_type = (string) ApplicationType::commercialTrustIndividualTrustee();
    $calculation->save();

    $this->it_submits_the_application($this->application);
});

it('can submit company with directors and beneficial ownners', function () {
    $this->setupFake('it_can_submit_company_with_directors_and_beneficial_ownners');

    $secondDirectorPerson = $this->application->people()->save(
        Person::factory()->primaryPerson()->create([
            'date_of_birth' => Date::parse('1986-11-10'),
            'mobile_phone' => '0413688492',
            'lender' => [
                'macquarie' => [
                    'otherHasCircumstancesChanging' => true,
                    'driversLicenceType' => LicenceType::full(),
                    'beneficiaryType' => BeneficiaryType::class(),
                    'name' => 'Christopher John',
                ],
            ],
        ])
    );

    // Addresses
    $currentAddress = $this->application->addresses()->save(
        Address::factory()->business()->create()
    );

    $currentOccupancy = $secondDirectorPerson->occupancies()->save(
        Occupancy::factory()->ownerOccupied()->current()->create([
            'start_date' => Date::parse('2010-01-01'),
        ])
    );

    $currentOccupancy->application()->associate($this->application);
    $currentAddress->occupancies()->save($currentOccupancy);

    $liability2 = $secondDirectorPerson->liabilities()->save(
        Liability::factory()->mortgageInvestment()->create([
            'interest_rate' => 4.75,
            'to_be_paid_out' => 'Yes',
            'financial_institution' => 'AMP',
        ])
    );

    $asset = $secondDirectorPerson->assets()->save(
        Asset::factory()->investmentProperty()->create([
            'application_id' => $this->application->id,
        ])
    );

    $asset->liabilities()->attach($liability2);
    $asset->save();

    // Partner Income
    $secondDirectorPerson->incomes()->save(
        $partnerIncome = Income::factory()->selfEmployedCompany()->create([
            'abn' => '85661663681',
            'income_situation' => (string) IncomeSituation::current(),
            'start_date' => '2011-08-01',
        ])
    )->application()->associate($this->application)->save();

    $currentAddress->incomes()->save($partnerIncome);

    $part = $this->application->parts()->save(
        Part::factory()->director()->make()
    );
    $part->parent()->associate($this->application->primaryBusiness());
    $part->child()->associate($secondDirectorPerson);
    $part->save();

    $part2 = $this->application->parts()->save(
        Part::factory()->beneficialOwner()->make()
    );
    $part2->parent()->associate($this->application->primaryBusiness());
    $part2->child()->associate($secondDirectorPerson);
    $part2->save();

    expect($this->application->people->filter->isDirector()->count())->toEqual(2);

    $this->it_submits_the_application($this->application);
});

it('can submit new motor vehicle with nvic', function () {
    $this->setupFake('it_can_submit_new_motor_vehicle_with_nvic');

    $purchase = $this->application->purchases->first();

    $purchase->update([
        'condition' => (string) Condition::new(),
        'nvic' => '06E719',
        'year_of_manufacture' => 2019,
        'odometer' => null,
        'variant' => null,
        'model' => null,
        'make' => null,
    ]);

    $this->it_submits_the_application($this->application);
});
