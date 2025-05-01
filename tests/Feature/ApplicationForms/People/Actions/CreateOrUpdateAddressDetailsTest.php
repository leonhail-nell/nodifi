<?php

declare(strict_types=1);

use App\ApplicationForms\People\Actions\CreateOrUpdateAddressDetails;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(CreateOrUpdateAddressDetails::class);
});

describe('the create or update address action', function () {
    it('creates an address', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::previous()->value,
            'situation' => ResidentialSituation::ownOutright()->value,
            'startDate' => '2020-06-24',
            'endDate' => '2022-06-24',
            'address' => [
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Springfield',
                'postcode' => '0000',
                'state' => State::southAustralia()->value,
                'country' => Country::australia()->value,
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
        );

        // Relationships to occupancy.
        expect($application->occupancies)->toHaveCount(1);
        expect($newOccupany = $application->occupancies->first())->not->toBeNull();
        expect($application->addresses)->toHaveCount(1);
        expect($newAddress = $newOccupany->address)->not->toBeNull();

        // Relationships to application.
        expect($application->addresses->first()->id)->toBe($newAddress->id);
        expect($person->occupancies->first()->address->id)->toBe($newAddress->id);

        // Updated fields.
        expect($person->occupancies->first()->address)
            ->street_number->toBe('123')
            ->street_name->toBe('Fake')
            ->street_type->toBe('Street')
            ->suburb->toBe('Springfield')
            ->postcode->toBe('0000')
            ->state->toBe(State::southAustralia()->value)
            ->country->toBe(Country::australia()->value);
        expect($person->occupancies->first())
            ->start_date->timestamp->toBe(Date::parse('2020-06-24')->timestamp)
            ->end_date->timestamp->toBe(Date::parse('2022-06-24')->timestamp)
            ->occupancy_situation->toBe(OccupancySituation::previous()->value)
            ->residential_situation->toBe(ResidentialSituation::ownOutright()->value);
    });

    it('updates an address', function () {
        $application = Application::create();
        $person = $application->people()->save(
            Person::factory()->withPaygIncome()->create()
        );
        $address = Address::factory()->create();
        $occupancy = $person->occupancies()->save(
            Occupancy::factory()->create()
        );
        $occupancy->address()->associate($address);

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::previous()->value,
            'situation' => ResidentialSituation::ownOutright()->value,
            'startDate' => '2020-06-24',
            'endDate' => '2022-06-24',
            'address' => [
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Springfield',
                'postcode' => '0000',
                'state' => State::southAustralia()->value,
                'country' => Country::australia()->value,
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
            $occupancy
        );

        // Relationships to occupancy.
        expect($application->occupancies)->toHaveCount(1);
        expect($newOccupany = $application->occupancies->first())->not->toBeNull();
        expect($application->addresses)->toHaveCount(1);
        expect($newAddress = $newOccupany->address)->not->toBeNull();

        // Relationships to application.
        expect($application->addresses->first()->id)->toBe($newAddress->id);
        expect($person->occupancies->first()->address->id)->toBe($newAddress->id);

        // Updated fields.
        expect($person->occupancies->first()->address)
            ->street_number->toBe('123')
            ->street_name->toBe('Fake')
            ->street_type->toBe('Street')
            ->suburb->toBe('Springfield')
            ->postcode->toBe('0000')
            ->state->toBe(State::southAustralia()->value)
            ->country->toBe(Country::australia()->value);
        expect($person->occupancies->first())
            ->start_date->timestamp->toBe(Date::parse('2020-06-24')->timestamp)
            ->end_date->timestamp->toBe(Date::parse('2022-06-24')->timestamp)
            ->occupancy_situation->toBe(OccupancySituation::previous()->value)
            ->residential_situation->toBe(ResidentialSituation::ownOutright()->value);
    });

    it('creates an asset record', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::current()->value,
            'situation' => ResidentialSituation::ownOutright()->value,
            'assetDetails' => [
                'assetValue' => '124.455',
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
        );

        // Relationships were created.
        expect($application->assets)->toHaveCount(1);
        expect($application->occupancies->first()->address->assets)->toHaveCount(1);
        expect($person->assets)->toHaveCount(1);

        // Fields updated.
        expect($person->assets->first())
            ->asset_value->toBe(124.46);
    });

    it('updates an asset record', function () {
        $application = Application::factory()->create();
        $person = $application->people()->save(Person::factory()->create());
        $occupancy = $person->occupancies()->save(Occupancy::factory()->current()->ownerOccupied()->withAddress()->create());

        $asset = Asset::factory()->investmentProperty()->create();
        $application->assets()->save($asset);
        $person->assets()->save($asset);
        $occupancy->address->assets()->save($asset);

        $request = UpdateAddressRequest::create('/', parameters: [
            'assetDetails' => [
                'assetValue' => '124.455',
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
            $occupancy
        );

        // Relationships were created.
        expect($application->assets)->toHaveCount(1);
        expect($application->occupancies->first()->address->assets)->toHaveCount(1);
        expect($person->assets)->toHaveCount(1);

        // Fields updated.
        expect($person->assets->first())
            ->id->toBe($asset->id)
            ->asset_value->toBe(124.46);
    });

    it('creates an expense record', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::current()->value,
            'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
            'expenseDetails' => [
                'paymentAmount' => '125.465',
                'paymentFrequency' => Frequency::weekly()->value,
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
        );

        // Relationships were created.
        expect($application->expenses)->toHaveCount(1);
        expect($application->occupancies->first()->address->expenses)->toHaveCount(1);
        expect($person->expenses)->toHaveCount(1);
        expect($person->assets)->toHaveCount(1);

        // Fields updated.
        expect($person->expenses->first())
            ->payment_amount->toBe(125.46)
            ->payment_frequency->toBe(Frequency::weekly()->value);
    });

    it('updates an expense record', function () {
        $application = Application::factory()->create();
        $person = $application->people()->save(Person::factory()->create());
        $occupancy = $person->occupancies()->save(Occupancy::factory()->current()->rentingAgent()->withAddress()->create());

        $expense = Expense::factory()->mortgageInvestment()->create();
        $application->expenses()->save($expense);
        $person->expenses()->save($expense);
        $occupancy->address->expenses()->save($expense);

        $request = UpdateAddressRequest::create('/', parameters: [
            'expenseDetails' => [
                'paymentAmount' => '125.465',
                'paymentFrequency' => Frequency::weekly()->value,
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
            $occupancy
        );

        // Relationships were created.
        expect($application->expenses)->toHaveCount(1);
        expect($application->occupancies->first()->address->expenses)->toHaveCount(1);
        expect($person->expenses)->toHaveCount(1);
        expect($person->assets)->toHaveCount(0);

        // Fields updated.
        expect($person->expenses->first())
            ->payment_amount->toBe(125.46)
            ->payment_frequency->toBe(Frequency::weekly()->value);
    });

    it('only attaches the expense record to the asset if there is one', function () {
        $application = Application::factory()->create();
        $person = $application->people()->save(Person::factory()->create());
        $occupancy = $person->occupancies()->save(Occupancy::factory()->current()->ownerOccupied()->withAddress()->create());

        $expense = Expense::factory()->mortgageOwner()->create();
        $application->expenses()->save($expense);
        $person->expenses()->save($expense);
        $occupancy->address->expenses()->save($expense);

        $asset = Asset::factory()->investmentProperty()->create();
        $application->assets()->save($asset);
        $person->assets()->save($asset);
        $occupancy->address->assets()->save($asset);

        $request = UpdateAddressRequest::create('/', parameters: [
            'expenseDetails' => [
                'paymentAmount' => '125.465',
                'paymentFrequency' => Frequency::weekly()->value,
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
            $occupancy
        );

        // Relationships were created.
        expect($application->expenses)->toHaveCount(1);
        expect($application->occupancies->first()->address->expenses)->toHaveCount(1);
        expect($person->expenses)->toHaveCount(1);
        expect($person->assets)->toHaveCount(1);
        expect($person->assets->first()->liabilities->first()->expenses)->toHaveCount(1);

        // Fields updated.
        expect($person->expenses->first())
            ->payment_amount->toBe(125.46)
            ->payment_frequency->toBe(Frequency::weekly()->value);
    });

    it('creates a liability', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::current()->value,
            'situation' => ResidentialSituation::mortgageOwnerOccupied()->value,
            'liabilityDetails' => [
                'financialInstitution' => FinancialInstitution::AMS()->value,
                'otherInstitution' => 'Foobar',
                'amountOwing' => '126.45',
                'amountFinanced' => '800.01',
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
        );

        // Relationships were created.
        expect($application->liabilities)->toHaveCount(1);
        expect($application->occupancies->first()->address->assets)->toHaveCount(1);
        expect($person->liabilities)->toHaveCount(1);
        expect($person->assets)->toHaveCount(1);

        // Fields updated.
        expect($person->liabilities->first())
            ->financial_institution->toBe(FinancialInstitution::AMS()->value)
            ->other_institution->toBe('Foobar')
            ->amount_owing->toBe(126.45)
            ->amount_financed->toBe(800.01);
    });

    it('updates a liability', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $application = Application::factory()->create();
        $person = $application->people()->save(Person::factory()->create());
        $occupancy = $person->occupancies()->save(Occupancy::factory()->current()->ownerOccupied()->withAddress()->create());

        $asset = Asset::factory()->ownerOccupied()->create();
        $application->assets()->save($asset);
        $person->assets()->save($asset);
        $occupancy->address->assets()->save($asset);

        $liability = Liability::factory()->mortgageOwner()->create();
        $application->liabilities()->save($liability);
        $person->liabilities()->save($liability);
        $asset->liabilities()->save($liability);

        $request = UpdateAddressRequest::create('/', parameters: [
            'liabilityDetails' => [
                'financialInstitution' => FinancialInstitution::AMS()->value,
                'otherInstitution' => 'Foobar',
                'amountOwing' => '126.45',
                'amountFinanced' => '800.01',
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
            $occupancy
        );

        // Relationships were created.
        expect($application->liabilities)->toHaveCount(1);
        expect($application->occupancies->first()->address->assets)->toHaveCount(1);
        expect($person->liabilities)->toHaveCount(1);
        expect($person->assets)->toHaveCount(1);

        // Fields updated.
        expect($person->liabilities->first())
            ->financial_institution->toBe(FinancialInstitution::AMS()->value)
            ->other_institution->toBe('Foobar')
            ->amount_owing->toBe(126.45)
            ->amount_financed->toBe(800.01);
    });

    it('deletes financial objects when they are no longer required', function () {
        $application = Application::factory()->create();
        $person = $application->people()->save(Person::factory()->create());
        $occupancy = $person->occupancies()->save(Occupancy::factory()->current()->ownerOccupied()->withAddress()->create());

        $asset = Asset::factory()->ownerOccupied()->create();
        $application->assets()->save($asset);
        $person->assets()->save($asset);
        $occupancy->address->assets()->save($asset);

        $expense = Expense::factory()->mortgageOwner()->create();
        $application->expenses()->save($expense);
        $person->expenses()->save($expense);
        $occupancy->address->expenses()->save($expense);

        $liability = Liability::factory()->mortgageOwner()->create();
        $application->liabilities()->save($liability);
        $person->liabilities()->save($liability);
        $asset->liabilities()->save($liability);

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::previous()->value,
            'situation' => ResidentialSituation::renterAgent()->value,
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
            $occupancy
        );

        expect($application->liabilities)->toHaveCount(0);
        expect($application->expenses)->toHaveCount(0);
        expect($application->assets)->toHaveCount(0);
        expect($person->liabilities)->toHaveCount(0);
        expect($person->expenses)->toHaveCount(0);
        expect($person->assets)->toHaveCount(0);

        expect($occupancy->refresh()->address->assets)->toHaveCount(0);
        expect($asset->expenses)->toHaveCount(0);
        expect($occupancy->address->expenses)->toHaveCount(0);
        expect($asset->liabilities)->toHaveCount(0);
    });

    it('does not save a liability for owned outright occupancies', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::current()->value,
            'situation' => ResidentialSituation::ownOutright()->value,
            'liabilityDetails' => [
                'financialInstitution' => FinancialInstitution::AMS()->value,
                'otherInstitution' => 'Foobar',
                'amountOwing' => '126.45',
                'amountFinanced' => '800.01',
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
        );

        expect($application->liabilities)->toHaveCount(0);
    });

    it('removes liabilities from owned outright occupancies', function () {
        $application = Application::factory()->create();
        $person = $application->people()->save(Person::factory()->create());
        $occupancy = $person->occupancies()->save(Occupancy::factory()->current()->ownerOccupied()->withAddress()->create());
        $application->addresses()->save($occupancy->address);
        $application->occupancies()->save($occupancy);

        $asset = Asset::factory()->ownerOccupied()->create();
        $application->assets()->save($asset);
        $person->assets()->save($asset);
        $occupancy->address->assets()->save($asset);

        $liability = Liability::factory()->mortgageOwner()->create();
        $application->liabilities()->save($liability);
        $person->liabilities()->save($liability);
        $asset->liabilities()->save($liability);

        $liability2 = Liability::factory()->mortgageOwner()->create();
        $application->liabilities()->save($liability2);
        $person->liabilities()->save($liability2);
        $asset->liabilities()->save($liability2);

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::current()->value,
            'situation' => ResidentialSituation::ownOutright()->value,
        ]);

        $this->action->__invoke(
            $request,
            $application,
            $person,
            $occupancy,
        );

        expect($application->liabilities)->toHaveCount(0);
    });

    it('creates an address with an empty residential situation', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::current()->value,
            'situation' => null,
        ]);

        expect($this->action->__invoke(
            $request,
            $application,
            $person,
        ))
            ->occupancy_situation
            ->toBe(OccupancySituation::current()->value);
    });

    it('will not create an expense if the situation is null and expense information is passed through', function () {
        $application = Application::factory()->create();
        $application->people()->save(
            $person = Person::factory()->create()
        );

        $request = UpdateAddressRequest::create('/', parameters: [
            'type' => OccupancySituation::current()->value,
            'situation' => null,
            'expenseDetails' => [
                'paymentAmount' => '125.465',
                'paymentFrequency' => Frequency::weekly()->value,
            ],
        ]);

        expect($occupancy = $this->action->__invoke(
            $request,
            $application,
            $person,
        ))
            ->residential_situation->toBeNull()
            ->occupancy_situation->toBe(OccupancySituation::current()->value);

        expect(Expense::forPersonAndAddress(
            $person,
            $occupancy->address
        )->first())->toBeNull();
    })->only();
});
