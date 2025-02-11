<?php

declare(strict_types=1);

use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\Condition;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\ResidentialStatus;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Carbon\Carbon;
use Database\Seeders\Tests\MacquarieConsumerApplicationTestSeeder;
use Tests\Unit\Lenders\Macquarie\Acceptance\ActualSubmission;

uses(ActualSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Macquarie');

beforeEach(function () {
    Carbon::setTestNow('2023-07-05');

    $this->seed(MacquarieConsumerApplicationTestSeeder::class);

    $this->application = Application::firstWhere('guid', MacquarieConsumerApplicationTestSeeder::APPLICATION_SECURED_MACQUARIE);
});

it('submits individual consumer application', function () {
    $this->setupFake('it_submits_individual_consumer_application');

    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $this->application->loan->update([
        'customer_discount_rate' => 0,
    ]);

    $this->application->purchases->first()->update([
        'condition' => (string) Condition::new(),
        'year_of_manufacture' => 2022,
        'purchase_known' => YesNo::yes(),
    ]);

    expect(ApplicationType::consumerIndividual())->toBe($this->application->calculation->application_type);
    expect($this->application->loan->customer_discount_rate)->toEqual(0);

    $purchase = $this->application->purchases->first();

    expect($purchase->condition)->toBe((string) Condition::new());
    expect($purchase->year_of_manufacture)->toBe(2022);
    expect($purchase->purchase_known)->toBe((string) YesNo::yes());

    $this->it_submits_the_application($this->application);
});

it('submits nbs consumer application', function () {
    $this->setupFake('it_submits_nbs_consumer_application');

    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ])->save();

    $this->application->loan->update([
        'customer_discount_rate' => 0.50,
    ]);

    $this->application->purchases->first()->update([
        'purchase_known' => YesNo::yes(),
        'condition' => (string) Condition::used(),
    ]);

    expect(ApplicationType::consumerIndividualNonBorrowingSpouse())->toBe($this->application->calculation->application_type);
    expect(ResidentialStatus::fromNodifi($this->application->primaryApplicant()->occupancies->first->isCurrent()->residential_situation)->value)->toBe((string) ResidentialStatus::ownMortgaged());
    expect($this->application->loan->customer_discount_rate)->toEqual(0.50);

    $purchase = $this->application->purchases->first();

    expect($purchase->purchase_known)->toBe((string) YesNo::yes());
    expect($purchase->condition)->toBe((string) Condition::used());
    expect($purchase->nvic)->not->toBeNull();
    expect($purchase->odometer)->not->toBeNull();

    $this->it_submits_the_application($this->application);
});

it('submits joint consumer application', function () {
    $this->setupFake('it_submits_joint_consumer_application');

    $this->application->loan->update([
        'customer_discount_rate' => 1.00,
    ]);

    $this->application->purchases->first()->update([
        'purchase_known' => YesNo::no(),
    ]);

    expect(ApplicationType::consumerJoint())->toBe($this->application->calculation->application_type);
    expect($this->application->loan->customer_discount_rate)->toEqual(1.00);
    expect($this->application->purchases->first()->purchase_known)->toBe((string) YesNo::no());
    expect((string) $this->application->purchases->first()->lender->macquarie->lvrBand)->toBe((string) LvrBand::bandA());

    $this->it_submits_the_application($this->application);
});

it('submits individual consumer application with other asset', function () {
    $this->setupFake('it_submits_individual_consumer_application_with_other_asset');

    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $this->application->purchases()->delete();

    $this->application->purchases()->save(
        Purchase::factory()->motorVehicle()->make([
            'condition' => (string) Condition::new(),
            'year_of_manufacture' => 2023,
            'nvic' => null,
            'purchase_known' => null,
            'lender' => [
                'macquarie' => [
                    'assetSubtype' => AssetSubtype::motovCarsOtherCarsAu(),
                    'bodyType' => BodyType::hatch(),
                    'lvrBand' => LvrBand::bandA(),
                ],
            ],
        ])
    );

    $this->application->loan->update([
        'customer_discount_rate' => -1.25,
    ]);

    expect(ApplicationType::consumerIndividual())->toBe($this->application->calculation->application_type);
    expect($this->application->loan->customer_discount_rate)->toEqual(-1.25);

    $purchase = $this->application->purchases->first();

    expect($purchase->condition)->toBe((string) Condition::new());
    expect($purchase->purchase_known)->toBeNull();
    expect($purchase->nvic)->toBeNull();
    expect($purchase->year_of_manufacture)->toBe(2023);

    $this->it_submits_the_application($this->application);
});

it('submits nbs consumer application with other asset', function () {
    $this->setupFake('it_submits_nbs_consumer_application_with_other_asset');

    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ])->save();

    $this->application->purchases()->delete();

    foreach ($this->application->people->reject->isNonPrimaryApplicant() as $people) {
        $people->occupancies->first->isCurrent()->update([
            'residential_situation' => 'Renter - Agent',
            'residential_category' => 'Renting',
        ]);
    }

    $this->application->purchases()->save(
        Purchase::factory()->motorVehicle()->make([
            'condition' => (string) Condition::new(),
            'year_of_manufacture' => 2023,
            'nvic' => null,
            'purchase_known' => null,
            'lender' => [
                'macquarie' => [
                    'assetSubtype' => AssetSubtype::motovCarsOtherCarsAu(),
                    'bodyType' => BodyType::hatch(),
                    'lvrBand' => LvrBand::bandA(),
                ],
            ],
        ])
    );

    $this->application->loan->update([
        'customer_discount_rate' => 1.25,
    ]);

    expect(ApplicationType::consumerIndividualNonBorrowingSpouse())->toBe($this->application->calculation->application_type);
    expect($this->application->loan->customer_discount_rate)->toEqual(1.25);

    $purchase = $this->application->purchases->first();

    expect($purchase->condition)->toBe((string) Condition::new());
    expect($purchase->purchase_known)->toBeNull();
    expect($purchase->nvic)->toBeNull();
    expect($purchase->year_of_manufacture)->toBe(2023);
    expect($purchase->payout_amount)->not->toBeNull();
    expect($purchase->trade_in_amount)->not->toBeNull();
    expect($purchase->cash_deposit)->not->toBeNull();
    expect($this->application->loan->lender_submission_fields->balloon)->toEqual(Money::make(3000));

    $this->it_submits_the_application($this->application);
});

it('submits individual consumer application with renting as residential status', function () {
    $this->setupFake('it_submits_individual_consumer_application_with_renting_as_residential_status');

    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $this->application->primaryApplicant()->occupancies->first->isCurrent()->update([
        'residential_situation' => 'Renter - Agent',
        'residential_category' => 'Renting',
    ]);

    $this->application->purchases()->update([
        'condition' => (string) Condition::used(),
    ]);

    expect(ApplicationType::consumerIndividual())->toBe($this->application->calculation->application_type);
    expect($this->application->purchases->first()->condition)->toBe((string) Condition::used());
    expect($this->application->primaryApplicant()->occupancies->first->isCurrent()->isRental())->toBeTrue();

    $this->it_submits_the_application($this->application);
});

it('submits individual consumer application with own mortgage as residential status', function () {
    $this->setupFake('it_submits_individual_consumer_application_with_own_mortgage_as_residential_status');

    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $this->application->primaryApplicant()->occupancies->first->isCurrent()->update([
        'residential_situation' => 'Mortgage - Owner Occupied',
        'residential_category' => 'Owner Occupied',
    ]);

    $this->application->purchases()->update([
        'condition' => (string) Condition::new(),
    ]);

    $purchase = $this->application->purchases->first();

    expect(ApplicationType::consumerIndividual())->toBe($this->application->calculation->application_type);
    expect($purchase->condition)->toBe((string) Condition::new());
    expect($this->application->primaryApplicant()->occupancies->first->isCurrent()->isMortgageOwnOutright())->toBeTrue();
    expect($purchase->payout_amount)->not->toBeNull();
    expect($purchase->trade_in_amount)->not->toBeNull();
    expect($purchase->cash_deposit)->not->toBeNull();
    expect($this->application->loan->lender_submission_fields->balloon)->toEqual(Money::make(3000));

    $this->it_submits_the_application($this->application);
});

it('submits individual consumer application with nvic in quote', function () {
    $this->setupFake('it_submits_individual_consumer_application_with_nvic_in_quote');

    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    expect($this->application->purchases->first()->nvic)->not->toBeNull();

    $this->it_submits_the_application($this->application);
});

it('submits individual consumer application with sale type dealer', function () {
    $this->setupFake('it_submits_individual_consumer_application_with_sale_type_dealer');

    $this->application->calculation->forceFill([
        'application_type' => (string) ApplicationType::consumerIndividual(),
    ])->save();

    $this->application->loan->update([
        'sale_type' => (string) SaleType::dealer(),
    ]);

    expect($this->application->loan->sale_type)->toBe((string) SaleType::dealer());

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
