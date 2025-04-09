<?php

declare(strict_types=1);

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\EstimateOffer;
use App\Lenders\Integrations\MoneyPlace\Enum\AddressStatus;
use App\Lenders\Integrations\MoneyPlace\Enum\AssetPurchaseType;
use App\Lenders\Integrations\MoneyPlace\Enum\Channel;
use App\Lenders\Integrations\MoneyPlace\Enum\Product;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Lenders\Integrations\MoneyPlace\Enum\State;
use App\Models\Application\Address;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\MaritalStatus;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-MoneyPlace', 'Lenders-MoneyPlace-Actions');

it('correctly sets estimate offer payload', function () {
    expect(
        Arr::except(
            EstimateOffer::fromApplication($this->traveler->getApplication())->toArray(),
            ['first_name', 'last_name', 'email'] // these need to be random values to avoid MoneyPlace's estimate caching
        )
    )->toMatchSnapshot();
});

it('defaults the channel to broker', function () {
    $estimateOffer = EstimateOffer::fromApplication($this->traveler->getApplication());

    EnumAssertions::assertSameEnum(Channel::broker(), $estimateOffer->channel);
});

it('correctly sets product', function (string $loanType, string $product) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => $loanType,
    ]);

    $estimateOffer = EstimateOffer::fromApplication($application);

    EnumAssertions::assertSameEnum(Product::$product(), $estimateOffer->product);
})->with('productProvider');

it('maps the purpose to purchase kind when secured and vehicle condition is new', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'kind_id' => (string) PurchaseKind::motorVehicle(),
        'condition' => (string) Condition::new(),
    ]);
    $estimateOffer = EstimateOffer::fromApplication($application);

    EnumAssertions::assertSameEnum(Purpose::newCar(), $estimateOffer->purpose);
});

it('maps the purpose to personal loan reason when unsecured', function () {
    $application = $this->traveler->getApplication();
    $application->purchases()->delete();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
    ]);
    $estimateOffer = EstimateOffer::fromApplication($application);

    EnumAssertions::assertSameEnum(Purpose::homeImprovement(), $estimateOffer->purpose);
});

it('maps the purpose to lender field purpose when loan reason is other', function () {
    $application = $this->traveler->getApplication();
    $application->purchases()->delete();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'personal_loan_reason' => (string) PersonalLoanReason::other(),
        'lender' => [
            'moneyPlace' => [
                'purpose' => Purpose::debtConsolidation(),
                'term' => 3,
            ],
        ],
    ]);
    $estimateOffer = EstimateOffer::fromApplication($application);

    EnumAssertions::assertSameEnum(Purpose::debtConsolidation(), $estimateOffer->purpose);
});

it('correctly computes the spouse annual income', function () {
    $application = $this->traveler->getApplication();
    $application->people->first->isNonPrimaryApplicant()->update([
        'marital_status' => (string) MaritalStatus::married(),
    ]);
    $application->people->first->isNonPrimaryApplicant()->incomes()->delete();

    $application->people->first->isNonPrimaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => 12546.0,
        ])
    )->application()->associate($application)->save();

    $estimateOffer = EstimateOffer::fromApplication($application)->toArray();

    expect($estimateOffer['spouse_annual_income'])->toBe(150552);
});

it('sets no driver license to true when person has no drivers license', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->update([
        'drivers_licence_state' => null,
        'drivers_licence_expiry' => null,
        'drivers_licence_number' => null,
        'drivers_licence_card_number' => null,
    ]);

    $estimateOffer = EstimateOffer::fromApplication($application);

    expect($estimateOffer->noDriversLicense)->toBeTrue();
    expect($estimateOffer->licenceNumber)->toBeNull();
    expect($estimateOffer->licenceState)->toBeNull();
    expect($estimateOffer->licenceCardNumber)->toBeNull();
    expect($estimateOffer->noDriversLicenceCardNumber)->toBeTrue();
});

it('sets no driver license to false when person has drivers license', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->update([
        'drivers_licence_state' => 'Queensland',
        'drivers_licence_expiry' => '2026-01-01',
        'drivers_licence_number' => 'MP0001',
        'drivers_licence_card_number' => '2',
    ]);

    $estimateOffer = EstimateOffer::fromApplication($application);

    expect($estimateOffer->noDriversLicense)->toBeFalse();
    expect($estimateOffer->licenceNumber)->toBe('MP0001');
    EnumAssertions::assertSameEnum(State::qld(), $estimateOffer->licenceState);
    expect($estimateOffer->licenceCardNumber)->toBe('2');
    expect($estimateOffer->noDriversLicenceCardNumber)->toBeFalse();
});

it('sets no driver license to true when drivers license state is outside australia', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->update([
        'drivers_licence_state' => 'Outside Australia',
        'drivers_licence_expiry' => '2026-01-01',
        'drivers_licence_number' => 'MP0001',
        'drivers_licence_card_number' => '2',
    ]);

    $estimateOffer = EstimateOffer::fromApplication($application);

    expect($estimateOffer->noDriversLicense)->toBeTrue();
    expect($estimateOffer->licenceNumber)->toBeNull();
    expect($estimateOffer->licenceState)->toBeNull();
    expect($estimateOffer->licenceCardNumber)->toBeNull();
    expect($estimateOffer->noDriversLicenceCardNumber)->toBeTrue();
});

it('correctly computes the sum of assets and liabilities', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->assets()->delete();
    $application->primaryApplicant()->liabilities()->delete();
    $application->primaryApplicant()->assets()->save(
        Asset::factory()->personalAccount()->create([
            'asset_value' => 54321,
        ])
    );
    $application->primaryApplicant()->liabilities()->save(
        Liability::factory()->creditCard()->create([
            'amount_owing' => 10000,
        ])
    );
    $application->primaryApplicant()->liabilities()->save(
        Liability::factory()->create([
            'kind_id' => (string) LiabilityKind::unsecuredPersonalLoan(),
            'amount_owing' => 25430,
        ])
    );

    $estimateOffer = EstimateOffer::fromApplication($application)->toArray();

    expect($estimateOffer['savings'])->toBe(54321);
    expect($estimateOffer['credit_card_balance'])->toBe(10000);
    expect($estimateOffer['personal_loan_balance'])->toBe(25430);
});

it('sets the asset details to null when unsecured', function () {
    $application = $this->traveler->getApplication();
    $application->purchases()->delete();
    $application->loan->update([
        'loan_type' => (string) LoanType::unsecured(),
        'personal_loan_reason' => (string) PersonalLoanReason::homeImprovements(),
    ]);
    $estimateOffer = EstimateOffer::fromApplication($application);

    expect($estimateOffer->assetPurchaseType)->toBeNull();
    expect($estimateOffer->assetYear)->toBeNull();
});

it('correctly sets the asset details when secured', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'sale_type' => (string) SaleType::dealer(),
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'kind_id' => (string) PurchaseKind::motorVehicle(),
        'year_of_manufacture' => 2021,
    ]);
    $estimateOffer = EstimateOffer::fromApplication($application);

    EnumAssertions::assertSameEnum(AssetPurchaseType::dealer(), $estimateOffer->assetPurchaseType);
    expect($estimateOffer->assetYear)->toBe(2021);
});

it('correctly sets asset year between 2000 2021', function (int $year, int $expected) {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => (string) LoanType::assetFinance(),
        'personal_loan_reason' => null,
    ]);
    $application->purchases->first()->update([
        'year_of_manufacture' => $year,
    ]);
    $estimateOffer = EstimateOffer::fromApplication($application);

    expect($estimateOffer->assetYear)->toBe($expected);
})->with('assetYearProvider');

it('correctly computes the net annual income', function () {
    $application = $this->traveler->getApplication();
    $application->primaryApplicant()->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => 12345.0,
        ])
    )->application()->associate($application)->save();

    $estimateOffer = EstimateOffer::fromApplication($application)->toArray();

    expect($estimateOffer['net_annual_income'])->toBe(148140);
});

it('correctly sets the employment details for payg employment', function () {
    $application = $this->traveler->getApplication();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create([
            'employment_job_status' => 'Full-Time',
            'net_monthly_amount' => '43000',
            'start_date' => '2016-08-01',
        ])
    );

    $submitApp = EstimateOffer::fromApplication($application)->toArray();

    expect($submitApp['employment'])->toBe('full time');
    expect($submitApp['net_annual_income'])->toBe(516000);
    expect($submitApp['employment_months'])->toBe(83);
});

it('correctly sets the employment details for self employed', function () {
    $application = $this->traveler->getApplication();
    $application->incomes()->delete();

    $application->primaryApplicant()->incomes()->save(
        Income::factory()->currentSelfEmployed()->create([
            'business_name' => 'Self Employed Business',
            'employment_job_status' => 'Self-Employed - Sole-Trader',
            'net_monthly_amount' => '43000',
            'start_date' => '2016-08-01',
            'end_date' => null,
        ])
    );

    $submitApp = EstimateOffer::fromApplication($application)->toArray();

    expect($submitApp['employment'])->toBe('self employed');
    expect($submitApp['net_annual_income'])->toBe(516000);
    expect($submitApp['employment_months'])->toBe(83);
});

it('returns correct enums for address status', function (string $enum, string $occupancyType) {
    $application = $this->traveler->getApplication();
    $application->getPrimaryPerson()->occupancies()->delete();

    $currentOccupancy = $application->getPrimaryPerson()->occupancies()->save(
        Occupancy::factory()->current()->create([
            'residential_situation' => $occupancyType,
            'application_id' => $application->id,
        ])
    );

    $currentAddress = $application->addresses()->save(
        Address::factory()->create([
            'street_number' => '6',
            'street_name' => 'Halton',
            'street_type' => 'St',
            'suburb' => 'Balcatta',
            'state' => 'Western Australia',
            'postcode' => '6021',
            'country' => 'Australia',
        ])
    );
    $currentAddress->occupancies()->save($currentOccupancy);

    EnumAssertions::assertSameEnum(AddressStatus::$enum(), EstimateOffer::fromApplication($application)->addressStatus);
})->with('addressStatusProvider');

it('excludes policy purchase', function () {
    $application = $this->traveler->getApplication();
    $application->loan->update([
        'loan_type' => LoanType::assetFinance()->value,
    ]);
    $application->purchases()->delete();

    $application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $application->purchases()->save(
        Purchase::factory()->motorVehicle()->make()
    );

    expect(EstimateOffer::fromApplication($application->fresh()))
        ->assetPurchaseType->toBe(AssetPurchaseType::private())
        ->purpose->toBe(Purpose::usedCar())
        ->assetYear->toBe(2019);
});

dataset('productProvider', function () {
    return [
        'Secured' => ['Asset Finance', 'secured'],
        'Unsecured' => ['Unsecured', 'unsecured'],
    ];
});

dataset('assetYearProvider', function () {
    return [
        '1996' => [1996, 2000],
        '2000' => [2000, 2000],
        '2015' => [2015, 2015],
        '2023' => [2023, 2021],
    ];
});

dataset('addressStatusProvider', function () {
    return [
        'homeOwnerWithMortgage' => ['home owner with mortgage', 'Mortgage - Owner Occupied'],
        'homeOwnerWithoutMortgage' => ['home owner without mortgage', 'Own Outright'],
        'renting' => ['renting', 'Renter - Agent'],
    ];
});
