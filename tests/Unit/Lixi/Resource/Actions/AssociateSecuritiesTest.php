<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Lixi\Actions\AssociateSecurities;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(
    TenantedTestCase::class,
    InvokesActions::class
)->group('Lixi', 'Lixi-Action');

describe(AssociateSecurities::class, function () {
    it('associates real estate assets as securities', function () {
        $fixture = $this->fixture('lixi/package/engagement-16115-asset-finance-referral');

        // Munge the fixture a bit to make it look as though the property is a security
        Arr::set($fixture, 'Package.Content.Application.LoanDetails.0.Security', [
            [
                '@x_Security' => 'FinancialInfo_16736009',
            ],
        ]);

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(new LixiPackage($fixture));

        $traveler->setFamResource(
            'Address_14097513',
            $application->addresses()->save(Address::factory()->make())->getKey()
        );

        $this->invokeAction(AssociateSecurities::class, $traveler);

        expect($application->refresh())
            ->loan->actual_total_amount_financed->toBe(740_000.0)
            ->purchases->contains(function (Purchase $purchase) {
                return $purchase->kind_id === Kinds\Purchase::realEstateEstablished()->value
                    && $purchase->purchase_price === 740_000.0
                    && $purchase->description === 'Owner Occupied - Owner Primary - Owns'
                    && is_null($purchase->build_date)
                    && $purchase->address()->exists();
            })->toBeTrue();
    });

    it('associates non-real estate assets as securities', function () {
        $fixture = $this->fixture('lixi/package/loan-options-pkg-4cd95b84-1715-4cb5-8a90-a09f888568b1');

        // Munge the fixture a bit to make it look as though the property is a security
        Arr::set($fixture, 'Package.Content.Application.LoanDetails.0.Security', [
            [
                '@x_Security' => 'asset-vehicles-0-2dcab9d4-d65d-4464-9bd0-8c4eb0f5845d',
            ],
        ]);

        Arr::set(
            $fixture,
            'Package.Content.Application.NonRealEstateAsset.3.MotorVehicle.@Description',
            'A beautiful motor vehicle'
        );

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(new LixiPackage($fixture));

        $this->invokeAction(AssociateSecurities::class, $traveler);

        assertDatabaseHas(Purchase::class, [
            'kind_id' => Kinds\Purchase::motorVehicle()->value,
            'purchase_price' => 1_000.0,
            'description' => 'A beautiful motor vehicle',
        ]);

        expect($application->refresh()->loan)
            ->actual_total_amount_financed->toBe(1_000.0);
    });
});
