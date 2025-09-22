<?php

declare(strict_types=1);

use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Lixi\Actions\AssociateRealEstateAssets;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Support\Arr;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociateRealEstateAssets::class, function () {
    it('associates real estate asset with an application', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-3f2553ca-5ee8-4ea1-aa31-0d62b3d1bb05-mortgage-liability')));

        $traveler->setFamResource(
            'Family_5163101',
            ($person = $application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateRealEstateAssets::class, $traveler);

        // Owner occupied mortgage
        expect($financialObject = FinancialObject::from($application->assets()->firstWhere([
            'kind_id' => Kinds\Asset::ownerOccupied()->value,
            'asset_description' => 'Owner Primary',
            'asset_value' => 500000.00,
        ])))
            ->people()->first()->id->toBe($person->getKey())
            ->and($financialObject->expenses->first())
            ->kind_id->toBe(Kinds\Expense::mortgageOwnerOccupied()->value)
            ->payment_amount->toBe(3500.00)
            ->payment_frequency->toBe(PaymentFrequency::Monthly->name)
            ->financial_institution->toBe(LenderSlug::Other->name)
            ->other_institution->toBe('ANZ Australia')
            ->and($financialObject->liabilities->first())
            ->kind_id->toBe('13-21')
            ->liability_description->toBe('Owner Occupied - Residential')
            ->amount_financed->toBe(390000.00)
            ->amount_owing->toBe(386999.00)
            ->financial_institution->toBe('Other')
            ->other_institution->toBe('ANZ Australia')
            ->loan_account_number->toBe('123456789');
    });

    it('does not associate a real estate asset with no kind', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-2521439-kindless-real-estate-asset')));

        $traveler->setFamResource(
            'Family_5163091',
            ($personOne = $application->people()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_5163092',
            ($personTwo = $application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateRealEstateAssets::class, $traveler);

        // Owner occupied asset with no kind
        expect($application->assets()->where([
            'asset_description' => 'Owner Primary',
            'asset_value' => 2000000.00,
            'description_other' => 'Owns',
        ])
            ->doesntExist())->toBeTrue();
    });

    it('associates all linked liabilities for a real estate asset', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/engagement-21693-asset-finance')));

        $traveler->setFamResource(
            'Family_10736352',
            ($mortgagee = $application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateRealEstateAssets::class, $traveler);

        $realEstate = $mortgagee
            ->assets()
            ->with('liabilities.expenses')
            ->where('kind_id', Kinds\Asset::ownerOccupied())->get();

        expect($realEstate)->toHaveCount(2);

        expect($realEstate->firstWhere('asset_value', 545000))->liabilities->toHaveCount(1);
        expect($realEstate->firstWhere('asset_value', 500000))->liabilities->toHaveCount(3);
    });

    it('loads the mortgage expense correctly when querying the person and address from the asset', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/engagement-21693-asset-finance')));

        $traveler->setFamResource(
            'Address_3452920',
            ($address = $application->addresses()->create())->getKey()
        );

        $traveler->setFamResource(
            'Family_10736352',
            ($mortgagee = $application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateRealEstateAssets::class, $traveler);

        $mortgagee
            ->assets()
            ->with('liabilities.expenses')
            ->firstWhere('kind_id', Kinds\Asset::ownerOccupied());

        expect(Expense::forPersonAndAddress($mortgagee, $address)->first())
            ->not->toBeNull()
            ->kind_id->toBe(Kinds\Expense::mortgageOwnerOccupied()->value)
            ->payment_amount->toBe(494.64)
            ->payment_frequency->toBe(PaymentFrequency::Monthly->value);
    });

    it('does not associate a real estate that is listed as a security', function () {
        $fixture = $this->fixture('lixi/package/engagement-16115-asset-finance-referral');

        // Munge the fixture a bit to make it look as though the property is a security
        Arr::set($fixture, 'Package.Content.Application.LoanDetails.0.Security', [
            [
                '@x_Security' => 'FinancialInfo_16736009',
            ],
        ]);

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($fixture));

        $traveler->setFamResource(
            'Family_10539309',
            $application->people()->create()->getKey()
        );

        $this->invokeAction(AssociateRealEstateAssets::class, $traveler);

        expect($application->fresh()->assets)->isEmpty()->toBeTrue();
    });

    it('maps the financial and other institution correctly', function () {
        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->create()
        )->setLixiPackage(new LixiPackage($this->fixture('lixi/package/mycrm-financial-and-other-institution')));

        $traveler->setFamResource(
            'Family_5163101',
            ($application->people()->create())->getKey()
        );

        $this->invokeAction(AssociateRealEstateAssets::class, $traveler);

        expect($financialObject = FinancialObject::from($application->assets()->firstWhere([
            'kind_id' => Kinds\Asset::ownerOccupied()->value,
            'asset_description' => 'Owner Primary',
            'asset_value' => 500000.00,
        ])))
            ->and($financialObject->expenses->first())
            ->financial_institution->toBe(FinancialInstitution::suncorpMetway()->value)
            ->other_institution->toBe('Suncorp')
            ->and($financialObject->liabilities->first())
            ->financial_institution->toBe(FinancialInstitution::suncorpMetway()->value)
            ->other_institution->toBe('Suncorp')
            ->and($financialObject->liabilities->last())
            ->financial_institution->toBe(FinancialInstitution::other()->value)
            ->other_institution->toBe('Zagga');
    });
});
