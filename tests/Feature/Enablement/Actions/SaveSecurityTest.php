<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateSecurityData;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Enablement\Actions\SaveSecurity;
use App\Enablement\Data\Responses\SecurityFormAdditionalData;
use App\Enablement\Data\Responses\SecurityFormData;
use App\Enablement\Data\Responses\SecurityFormPriceData;
use App\Enablement\Data\Responses\SecurityFormPurchaseData;
use App\Enablement\Data\Responses\SecurityFormVendorData;
use App\Enablement\Http\Requests\SaveSecurityRequest;
use App\Enums\AuState;
use App\Enums\Purchases\VendorType;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\BodyType;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Transmission;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $this->application->purchases()->save(
        $this->purchase = Purchase::factory()->motorVehicle()
            ->withAddress()->create()
    );

    $this->action = app(SaveSecurity::class);

    $this->securityRequest = new SaveSecurityRequest([
        'id' => $this->purchase->id,
        'kind' => Kinds\Purchase::motorVehicle()->value,
        'vendorDetails' => [
            'isVendorFound' => true,
            'type' => VendorType::Dealer->value,
            'business' => 'Car Dealer',
            'name' => 'vero',
            'phone' => '0419845874',
            'email' => 'vendor@test.com',
            'address' => [
                'id' => $this->purchase->address->id,
                'streetNumber' => '4',
                'streetName' => 'Hunstman',
                'streetType' => 'CTR',
                'suburb' => 'Pyrmont',
                'postcode' => '2011',
                'state' => State::newSouthWales()->value,
                'country' => Country::australia()->value,
            ],
        ],
        'securityDetails' => [
            'condition' => Condition::new()->value,
            'yearOfManufacture' => '2016',
            'make' => 'Nissan',
            'model' => 'Terra',
            'variant' => '2.5L 4x2 VE AT',
        ],
        'priceDetails' => [
            'purchasePrice' => Money::make(35000),
            'cashDeposit' => Money::make(1000),
            'tradeInAmount' => Money::make(500),
            'tradeInDescription' => 'Test trade in',
            'payoutAmount' => Money::make(2000),
            'payoutTo' => 'Nissan Inc',
            'stampDuty' => Money::make(1500),
            'gst' => Money::make(3500),
        ],
        'additionalDetails' => [
            'vin' => 'ZFAEFA261RX123456',
            'nvic' => 'NBHYU123',
            'serialNumber' => '3453244',
            'hin' => '12345',
            'engineNumber' => 'B123',
            'registrationNumber' => 'ABC678',
            'registrationState' => AuState::ACT->value,
            'buildDate' => '2021-12-30',
            'complianceDate' => '2021-12-14',
            'colour' => 'red',
            'bodyType' => BodyType::Sedan->value,
            'transmission' => Transmission::Automatic->value,
            'odometer' => '20',
            'hours' => '24',
            'fuelType' => FuelType::Diesel->value,
        ],
        'valuation' => [
            'valuerName' => 'John Valuer',
            'valuationMethod' => null,
            'valuationDate' => '2026-01-15',
            'valuationAmount' => Money::make(32000),
        ],
    ]);

    $this->addressData = new UpdateAddressData(
        street_number: '4',
        street_name: 'Hunstman',
        street_type: 'CTR',
        suburb: 'Pyrmont',
        state: 'New South Wales',
        postcode: '2011',
        country: 'Australia',
    );

    $this->securityData = UpdateSecurityData::fromSaveSecurityRequest(
        $this->securityRequest
    );
});

describe(SaveSecurity::class, function () {
    it('updates security successfully', function () {
        $security = $this->action->__invoke(
            application: $this->application,
            securityData: $this->securityData,
            addressData: $this->addressData,
            purchase: $this->purchase,
        );

        expect(SecurityFormData::fromPurchase($security))
            ->id->toBe($security->id)
            ->kind->toBe('9-2')
            ->vendorDetails->not->toBeEmpty()
            ->securityDetails->not->toBeEmpty()
            ->priceDetails->not->toBeEmpty()
            ->additionalDetails->not->toBeEmpty();
    });

    it('creates a new address record if security has no related address', function () {
        $this->purchase->address()->delete();
        expect($this->purchase->fresh()->address)->toBeNull();

        $security = $this->action->__invoke(
            application: $this->application,
            securityData: $this->securityData,
            addressData: $this->addressData,
            purchase: $this->purchase->fresh(),
        );

        expect(SecurityFormData::fromPurchase($security))
            ->id->toBe($security->id)
            ->vendorDetails->address->fullAddress->toBe('4 Hunstman CTR, Pyrmont, New South Wales, 2011');
    });

    it('updates existing related address of security record', function () {
        expect($this->purchase->address)->not->toBeNull();

        $security = $this->action->__invoke(
            application: $this->application,
            securityData: $this->securityData,
            addressData: $this->addressData,
            purchase: $this->purchase,
        );

        expect(SecurityFormData::fromPurchase($security))
            ->id->toBe($security->id)
            ->vendorDetails->address->fullAddress->toBe('4 Hunstman CTR, Pyrmont, New South Wales, 2011');
    });

    it('updates vendor details of security record', function () {
        $security = $this->action->__invoke(
            application: $this->application,
            securityData: $this->securityData,
            addressData: $this->addressData,
            purchase: $this->purchase,
        );

        expect(SecurityFormData::fromPurchase($security)->vendorDetails)
            ->toBeInstanceOf(SecurityFormVendorData::class)
            ->type->toBe(VendorType::Dealer)
            ->business->toBe('Car Dealer')
            ->name->toBe('vero')
            ->phone->toBe('0419845874')
            ->email->toBe('vendor@test.com')
            ->address->toBeInstanceOf(AddressData::class)
            ->address->fullAddress->toBe('4 Hunstman CTR, Pyrmont, New South Wales, 2011');
    });

    it('updates security details of security record', function () {
        $security = $this->action->__invoke(
            application: $this->application,
            securityData: $this->securityData,
            addressData: $this->addressData,
            purchase: $this->purchase,
        );

        expect(SecurityFormData::fromPurchase($security)->securityDetails)
            ->toBeInstanceOf(SecurityFormPurchaseData::class)
            ->condition->toBe(Condition::new())
            ->yearOfManufacture->toBe('2016')
            ->make->toBe('Nissan')
            ->model->toBe('Terra')
            ->variant->toBe('2.5L 4x2 VE AT');
    });

    it('updates price details of security record', function () {
        $security = $this->action->__invoke(
            application: $this->application,
            securityData: $this->securityData,
            addressData: $this->addressData,
            purchase: $this->purchase,
        );

        expect(SecurityFormData::fromPurchase($security)->priceDetails)
            ->toBeInstanceOf(SecurityFormPriceData::class)
            ->purchasePrice->toDecimal()->toBe('35000.00')
            ->cashDeposit->toDecimal()->toBe('1000.00')
            ->tradeInAmount->toDecimal()->toBe('500.00')
            ->tradeInDescription->toBe('Test trade in')
            ->payoutAmount->toDecimal()->toBe('2000.00')
            ->payoutTo->toBe('Nissan Inc')
            ->stampDuty->toDecimal()->toBe('1500.00')
            ->gst->toDecimal()->toBe('3500.00');
    });

    it('updates additional details of security record', function () {
        $security = $this->action->__invoke(
            application: $this->application,
            securityData: $this->securityData,
            addressData: $this->addressData,
            purchase: $this->purchase,
        );

        expect(SecurityFormData::fromPurchase($security)->additionalDetails)
            ->toBeInstanceOf(SecurityFormAdditionalData::class)
            ->vin->toBe('ZFAEFA261RX123456')
            ->nvic->toBe('NBHYU123')
            ->serialNumber->toBe('3453244')
            ->hin->toBe('12345')
            ->engineNumber->toBe('B123')
            ->registrationNumber->toBe('ABC678')
            ->registrationState->value->toBe(State::australianCapitalTerritory()->value)
            ->buildDate->toDateString()->toBe('2021-12-30')
            ->complianceDate->toDateString()->toBe('2021-12-14')
            ->colour->toBe('red')
            ->bodyType->toBe(BodyType::Sedan)
            ->transmission->toBe(Transmission::Automatic)
            ->odometer->toBe('20')
            ->hours->toBe('24')
            ->fuelType->toBe(FuelType::Diesel)
            ->valuerName->toBe('John Valuer')
            ->valuationDate->toDateString()->toBe('2026-01-15')
            ->valuationAmount->toDecimal()->toBe('32000.00');
    });
});
