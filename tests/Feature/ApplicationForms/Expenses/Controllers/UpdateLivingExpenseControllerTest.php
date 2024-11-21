<?php

declare(strict_types=1);

use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\Enums\LivingExpenseType;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($this->actor);

    $this->expense = Expense::factory()
        ->livingExpenses()
        ->for($this->application)
        ->create();
});

it('updates all the living expenses when they dont exist', function () {
    patchJson(
        uri: route('api.v2.applications.forms.expenses.living.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'ownerOccupiedPropertyMaintenance' => '12345.67',
            'ownerOccupiedCouncilRates' => '12345.67',
            'investmentPropertyMaintenance' => '12345.67',
            'investmentPropertyCouncilRates' => '12345.67',
            'bodyCorporateStrataLandTax' => '12345.67',
            'electricity' => '12345.67',
            'gas' => '12345.67',
            'water' => '12345.67',
            'phoneAndInternet' => '12345.67',
            'payTvAndStreamingServices' => '12345.67',
            'homeAndContentsInsurance' => '12345.67',
            'motorVehicleInsurance' => '12345.67',
            'otherVehicleInsurance' => '12345.67',
            'healthInsurance' => '12345.67',
            'sicknessAccidentIncomeLifeInsurance' => '12345.67',
            'otherInsurance' => '12345.67',
            'earlyChildhoodEducation' => '12345.67',
            'publicSchooling' => '12345.67',
            'privateSchooling' => '12345.67',
            'higherEducationAndCourses' => '12345.67',
            'motorVehicleRegistration' => '12345.67',
            'motorVehicleMaintenance' => '12345.67',
            'motorVehicleFuel' => '12345.67',
            'otherVehicleRegistration' => '12345.67',
            'otherVehicleMaintenance' => '12345.67',
            'otherVehicleFuel' => '12345.67',
            'groceriesFoodAndAlcohol' => '12345.67',
            'clothingAndPersonalCare' => '12345.67',
            'medicalAndHealth' => '12345.67',
            'recreationAndEntertainment' => '12345.67',
            'holidaysAndTravel' => '12345.67',
            'gambling' => '12345.67',
            'publicTransportAndParking' => '12345.67',
            'petCare' => '12345.67',
            'familyMaintenance' => '12345.67',
            'otherGeneralLiving' => '12345.67',
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->total->value->toBe('444444.12')
                ->ownerOccupiedPropertyMaintenance->value->toBe('12345.67')
                ->ownerOccupiedCouncilRates->value->toBe('12345.67')
                ->investmentPropertyMaintenance->value->toBe('12345.67')
                ->investmentPropertyCouncilRates->value->toBe('12345.67')
                ->bodyCorporateStrataLandTax->value->toBe('12345.67')
                ->electricity->value->toBe('12345.67')
                ->gas->value->toBe('12345.67')
                ->water->value->toBe('12345.67')
                ->phoneAndInternet->value->toBe('12345.67')
                ->payTvAndStreamingServices->value->toBe('12345.67')
                ->homeAndContentsInsurance->value->toBe('12345.67')
                ->motorVehicleInsurance->value->toBe('12345.67')
                ->otherVehicleInsurance->value->toBe('12345.67')
                ->healthInsurance->value->toBe('12345.67')
                ->sicknessAccidentIncomeLifeInsurance->value->toBe('12345.67')
                ->otherInsurance->value->toBe('12345.67')
                ->earlyChildhoodEducation->value->toBe('12345.67')
                ->publicSchooling->value->toBe('12345.67')
                ->privateSchooling->value->toBe('12345.67')
                ->higherEducationAndCourses->value->toBe('12345.67')
                ->motorVehicleRegistration->value->toBe('12345.67')
                ->motorVehicleMaintenance->value->toBe('12345.67')
                ->motorVehicleFuel->value->toBe('12345.67')
                ->otherVehicleRegistration->value->toBe('12345.67')
                ->otherVehicleMaintenance->value->toBe('12345.67')
                ->otherVehicleFuel->value->toBe('12345.67')
                ->groceriesFoodAndAlcohol->value->toBe('12345.67')
                ->clothingAndPersonalCare->value->toBe('12345.67')
                ->medicalAndHealth->value->toBe('12345.67')
                ->recreationAndEntertainment->value->toBe('12345.67')
                ->holidaysAndTravel->value->toBe('12345.67')
                ->gambling->value->toBe('12345.67')
                ->publicTransportAndParking->value->toBe('12345.67')
                ->petCare->value->toBe('12345.67')
                ->familyMaintenance->value->toBe('12345.67')
                ->otherGeneralLiving->value->toBe('12345.67');
        });

    expect($this->expense->livingExpenses)->toHaveCount(36);
});

it('updates a living expenses when it exists', function () {
    $this->expense->livingExpenses()->save(LivingExpense::make([
        'frequency' => Frequency::annual(),
        'amount' => 120_000,
        'type' => LivingExpenseType::OwnerOccupiedPropertyMaintenance,
    ]));

    patchJson(
        uri: route('api.v2.applications.forms.expenses.living.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'ownerOccupiedPropertyMaintenance' => '12345.67',
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->total->value->toBe('12345.67')
                ->ownerOccupiedPropertyMaintenance->value->toBe('12345.67');
        });

    expect($this->expense->livingExpenses)->toHaveCount(1);
});

it('validates the payload', function () {
    patchJson(
        uri: route('api.v2.applications.forms.expenses.living.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'ownerOccupiedPropertyMaintenance' => 'not-a-number',
            'ownerOccupiedCouncilRates' => 'null',
            'investmentPropertyMaintenance' => 'not-a-number',
            'investmentPropertyCouncilRates' => '-1',
            'bodyCorporateStrataLandTax' => '10,000.12',
            'electricity' => '-100000000000.00',
            'gas' => 'not-a-number',
            'water' => 'not-a-number',
            'phoneAndInternet' => 'not-a-number',
            'payTvAndStreamingServices' => 'not-a-number',
            'homeAndContentsInsurance' => 'not-a-number',
            'motorVehicleInsurance' => 'not-a-number',
            'otherVehicleInsurance' => 'not-a-number',
            'healthInsurance' => 'not-a-number',
            'sicknessAccidentIncomeLifeInsurance' => 'not-a-number',
            'otherInsurance' => 'not-a-number',
            'earlyChildhoodEducation' => 'not-a-number',
            'publicSchooling' => 'not-a-number',
            'privateSchooling' => 'not-a-number',
            'higherEducationAndCourses' => 'not-a-number',
            'motorVehicleRegistration' => 'not-a-number',
            'motorVehicleMaintenance' => 'not-a-number',
            'motorVehicleFuel' => 'not-a-number',
            'otherVehicleRegistration' => 'not-a-number',
            'otherVehicleMaintenance' => 'not-a-number',
            'otherVehicleFuel' => 'not-a-number',
            'groceriesFoodAndAlcohol' => 'not-a-number',
            'clothingAndPersonalCare' => 'not-a-number',
            'medicalAndHealth' => 'not-a-number',
            'recreationAndEntertainment' => 'not-a-number',
            'holidaysAndTravel' => 'not-a-number',
            'gambling' => 'not-a-number',
            'publicTransportAndParking' => 'not-a-number',
            'petCare' => 'not-a-number',
            'familyMaintenance' => 'not-a-number',
            'otherGeneralLiving' => 'not-a-number',
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'ownerOccupiedPropertyMaintenance',
            'ownerOccupiedCouncilRates',
            'investmentPropertyMaintenance',
            'investmentPropertyCouncilRates',
            'bodyCorporateStrataLandTax',
            'electricity',
            'gas',
            'water',
            'phoneAndInternet',
            'payTvAndStreamingServices',
            'homeAndContentsInsurance',
            'motorVehicleInsurance',
            'otherVehicleInsurance',
            'healthInsurance',
            'sicknessAccidentIncomeLifeInsurance',
            'otherInsurance',
            'earlyChildhoodEducation',
            'publicSchooling',
            'privateSchooling',
            'higherEducationAndCourses',
            'motorVehicleRegistration',
            'motorVehicleMaintenance',
            'motorVehicleFuel',
            'otherVehicleRegistration',
            'otherVehicleMaintenance',
            'otherVehicleFuel',
            'groceriesFoodAndAlcohol',
            'clothingAndPersonalCare',
            'medicalAndHealth',
            'recreationAndEntertainment',
            'holidaysAndTravel',
            'gambling',
            'publicTransportAndParking',
            'petCare',
            'familyMaintenance',
            'otherGeneralLiving',
        );
});

it('allows updates with null and empty strings', function () {
    patchJson(
        uri: route('api.v2.applications.forms.expenses.living.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'gas' => '200',
            'electricity' => '200',
        ])
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->electricity->value->toBe('200.00')
                ->gas->value->toBe('200.00');
        });

    patchJson(
        uri: route('api.v2.applications.forms.expenses.living.update', [
            'application' => $this->application->guid,
        ]),
        data: [
            'gas' => '',
            'electricity' => null,
        ])
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->electricity->value->toBe('0.00')
                ->gas->value->toBe('0.00');
        });
});

it('creates and updates expense if one does not exist and attaches to people on application', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor = $this->resolveActor('user'),
    ]);

    AddApplicationPart::make($application)
        ->add($person = Person::factory()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($application)
        ->add($nonBorrowingSpouse = Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::nonBorrowingSpouse())
        ->save();

    patchJson(
        uri: route('api.v2.applications.forms.expenses.living.update', [
            'application' => $application->guid,
        ]),
        data: [
            'phoneAndInternet' => '200',
        ])
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->phoneAndInternet->value->toBe('200.00');
        });

    expect($application->expenses->first->isLivingExpense()->livingExpenses)->toHaveCount(1);
    expect($person->expenses->first->isLivingExpense()->livingExpenses)->toHaveCount(1);
    expect($nonBorrowingSpouse->expenses->first->isLivingExpense()->livingExpenses)->toHaveCount(1);
});
