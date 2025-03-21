<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Actions\SaveIncomeRentalDetails;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IndividualIncomeRentalAssetDetailsData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\LiabilityDetailsData;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('saves rental details', function () {
    $incomeToUpdate = Income::factory()
        ->current()
        ->for(Application::factory()->consumerNonBorrowingSpouse())
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $person1 = $incomeToUpdate->application->people->get(0)->id,
            $person2 = $incomeToUpdate->application->people->get(1)->id,
        ],
        assetValue: Money::make(123.45),
        ownedOutright: false,
        liabilityDetails: [
            new LiabilityDetailsData(
                id: null,
                kind: Kinds\Liability::lineOfCreditSecured(),
                amountOwing: Money::make(111.11),
                amountFinanced: Money::make(222.22),
                financialInstitution: FinancialInstitution::AMP(),
                otherInstitution: 'Other Institution',
                toBePaidOut: false,
                paymentAmount: Money::make(11.11),
                paymentFrequency: Frequency::weekly(),
            ),
        ]
    );

    $traveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate,
        $data
    ));

    expect($traveller->income)
        ->assets->toHaveCount(1)
        ->assets->first()->asset_value->toBe(123.45)
        ->assets->first()->liabilities->toHaveCount(1)
        ->assets->first()->liabilities->first()->kind_id->toBe((string) Kinds\Liability::lineOfCreditSecured())
        ->assets->first()->liabilities->first()->amount_owing->toBe(111.11)
        ->assets->first()->liabilities->first()->amount_financed->toBe(222.22)
        ->assets->first()->liabilities->first()->financial_institution->toBe(FinancialInstitution::AMP()->value)
        ->assets->first()->liabilities->first()->other_institution->toBe('Other Institution')
        ->assets->first()->liabilities->first()->to_be_paid_out->toBe(YesNo::No->value)
        ->assets->first()->liabilities->first()->expenses->toHaveCount(1)
        ->assets->first()->liabilities->first()->expenses->first()->kind_id->toBe((string) Kinds\Expense::lineOfCreditSecured())
        ->assets->first()->liabilities->first()->expenses->first()->payment_amount->toBe(11.11)
        ->assets->first()->liabilities->first()->expenses->first()->payment_frequency->toBe(Frequency::weekly()->value)
        ->assets->first()->expenses->toBeEmpty()
        ->assets->first()->people->toHaveCount(2)
        ->assets->first()->people->get(0)->id->toBe($person1)
        ->assets->first()->people->get(1)->id->toBe($person2)
        ->address->street_number->toBe('262')
        ->address->street_name->toBe('Marion')
        ->address->street_type->toBe('Road')
        ->address->suburb->toBe('Netley')
        ->address->state->toBe('South Australia')
        ->address->postcode->toBe('5037');
});

it('does not save liability details if owned outright', function () {
    $incomeToUpdate = Income::factory()
        ->current()
        ->for(Application::factory()->consumerNonBorrowingSpouse())
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $person1 = $incomeToUpdate->application->people->get(0)->id,
            $person2 = $incomeToUpdate->application->people->get(1)->id,
        ],
        assetValue: Money::make(123.45),
        ownedOutright: true,
        liabilityDetails: [
            new LiabilityDetailsData(
                id: null,
                kind: Kinds\Liability::lineOfCreditSecured(),
                amountOwing: Money::make(111.11),
                amountFinanced: Money::make(222.22),
                financialInstitution: FinancialInstitution::AMP(),
                otherInstitution: 'Other Institution',
                toBePaidOut: false,
                paymentAmount: Money::make(11.11),
                paymentFrequency: Frequency::weekly(),
            ),
        ]
    );

    $traveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate,
        $data
    ));

    expect($traveller->income)
        ->assets->toHaveCount(1)
        ->assets->first()->asset_value->toBe(123.45)
        ->assets->first()->liabilities->toHaveCount(0)
        ->assets->first()->expenses->toHaveCount(1)
        ->assets->first()->people->toHaveCount(2)
        ->assets->first()->people->get(0)->id->toBe($person1)
        ->assets->first()->people->get(1)->id->toBe($person2)
        ->address->street_number->toBe('262')
        ->address->street_name->toBe('Marion')
        ->address->street_type->toBe('Road')
        ->address->suburb->toBe('Netley')
        ->address->state->toBe('South Australia')
        ->address->postcode->toBe('5037');
});

it('does not save rental details for another kind', function () {
    $incomeToUpdate = Income::factory()
        ->current()
        ->for(Application::factory()->consumerNonBorrowingSpouse())
        ->create([
            'kind_id' => Kinds\Income::otherIncome(),
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $incomeToUpdate->application->people->get(0)->id,
            $incomeToUpdate->application->people->get(1)->id,
        ],
        assetValue: Money::make(123.45),
        ownedOutright: false,
        liabilityDetails: [
            new LiabilityDetailsData(
                id: null,
                kind: Kinds\Liability::lineOfCreditSecured(),
                amountOwing: Money::make(111.11),
                amountFinanced: Money::make(222.22),
                financialInstitution: FinancialInstitution::AMP(),
                otherInstitution: 'Other Institution',
                toBePaidOut: false,
                paymentAmount: Money::make(11.11),
                paymentFrequency: Frequency::weekly(),
            ),
        ]
    );

    $traveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate,
        $data
    ));

    expect($traveller->income)->assets->toHaveCount(0);
});

it('associates people to the asset', function () {
    $incomeToUpdate = Income::factory()
        ->current()
        ->for(Application::factory()->consumerNonBorrowingSpouse())
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $person1 = $incomeToUpdate->application->people->get(0)->id,
            $person2 = $incomeToUpdate->application->people->get(1)->id,
        ],
        assetValue: Money::make(123.45),
        ownedOutright: false,
        liabilityDetails: [
            new LiabilityDetailsData(
                id: null,
                kind: Kinds\Liability::lineOfCreditSecured(),
                amountOwing: Money::make(111.11),
                amountFinanced: Money::make(222.22),
                financialInstitution: FinancialInstitution::AMP(),
                otherInstitution: 'Other Institution',
                toBePaidOut: false,
                paymentAmount: Money::make(11.11),
                paymentFrequency: Frequency::weekly(),
            ),
        ]
    );

    $traveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate,
        $data
    ));

    expect($traveller->income->assets->first()->people)
        ->toHaveCount(2)
        ->get(0)->id->toBe($person1)
        ->get(1)->id->toBe($person2);
});

it('updates existing rental details', function () {
    $incomeToUpdate = Income::factory()
        ->current()
        ->for($application = Application::factory()->consumerNonBorrowingSpouse()->create())
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $application->assets()->delete();
    $application->liabilities()->delete();
    $application->expenses()->delete();
    $application->addresses()->delete();

    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $incomeToUpdate->application->people->get(0)->id,
            $incomeToUpdate->application->people->get(1)->id,
        ],
        assetValue: Money::make(123.45),
        ownedOutright: false,
        liabilityDetails: [
            new LiabilityDetailsData(
                id: null,
                kind: Kinds\Liability::lineOfCreditSecured(),
                amountOwing: Money::make(111.11),
                amountFinanced: Money::make(222.22),
                financialInstitution: FinancialInstitution::AMP(),
                otherInstitution: 'Other Institution',
                toBePaidOut: false,
                paymentAmount: Money::make(11.11),
                paymentFrequency: Frequency::weekly(),
            ),
        ]
    );

    // Run the action twice and ensure it doesn't create multiple financial objects.
    $traveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate,
        $data
    ));

    $secondTraveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate->refresh(),
        IncomeFormData::fromIncome($incomeToUpdate->refresh())
    ));

    $secondTraveller = (new SaveIncomeRentalDetails())->__invoke($secondTraveller);

    expect($application->assets->count())->toBeOne();
    expect($application->liabilities->count())->toBeOne();
    expect($application->expenses->count())->toBeOne();
    expect($incomeToUpdate->application->addresses->count())->toBeOne();
});

it('removes existing liabilities if they are not in the payload', function () {
    $incomeToUpdate = Income::factory()
        ->current()
        ->for($application = Application::factory()->consumerNonBorrowingSpouse()->create())
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $application->assets()->delete();
    $application->liabilities()->delete();
    $application->expenses()->delete();
    $application->addresses()->delete();

    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $incomeToUpdate->application->people->get(0)->id,
            $incomeToUpdate->application->people->get(1)->id,
        ],
        assetValue: Money::make(123.45),
        ownedOutright: false,
        liabilityDetails: [
            new LiabilityDetailsData(
                id: null,
                kind: Kinds\Liability::lineOfCreditSecured(),
                amountOwing: Money::make(111.11),
                amountFinanced: Money::make(222.22),
                financialInstitution: FinancialInstitution::AMP(),
                otherInstitution: 'Other Institution',
                toBePaidOut: false,
                paymentAmount: Money::make(11.11),
                paymentFrequency: Frequency::weekly(),
            ),
        ]
    );

    $secondData = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $secondData->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $incomeToUpdate->application->people->get(0)->id,
            $incomeToUpdate->application->people->get(1)->id,
        ],
        assetValue: Money::make(123.45),
        ownedOutright: false,
        liabilityDetails: []
    );

    // Run the action twice and ensure it doesn't create multiple financial objects.
    $traveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate,
        $data
    ));

    expect(Liability::count())->toBe(1);
    expect(Expense::count())->toBe(1);

    $secondTraveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate->refresh(),
        $secondData
    ));

    $secondTraveller = (new SaveIncomeRentalDetails())->__invoke($secondTraveller);

    expect(Liability::count())->toBe(0);
    expect(Expense::count())->toBe(0);
});

it('detaches people from the financial object', function () {
    $incomeToUpdate = Income::factory()
        ->current()
        ->for(Application::factory()->consumerNonBorrowingSpouse())
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    FinancialObject::from($incomeToUpdate)
        ->addAsset(Asset::factory()->create())
        ->attachParties([
            $person1 = $incomeToUpdate->application->people->get(0),
            $person2 = $incomeToUpdate->application->people->get(1),
        ]);

    $data = IncomeFormData::fromIncome(Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $person2->id,
        ],
        assetValue: Money::make(123.45),
        ownedOutright: false,
        liabilityDetails: [
            new LiabilityDetailsData(
                id: null,
                kind: Kinds\Liability::lineOfCreditSecured(),
                amountOwing: Money::make(111.11),
                amountFinanced: Money::make(222.22),
                financialInstitution: FinancialInstitution::AMP(),
                otherInstitution: 'Other Institution',
                toBePaidOut: false,
                paymentAmount: Money::make(11.11),
                paymentFrequency: Frequency::weekly(),
            ),
        ]
    );

    $traveller = (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate->refresh(),
        $data
    ));

    expect($incomeToUpdate->assets->first()->refresh()->people)
        ->toHaveCount(1)
        ->get(0)->id->toBe($person2->id);
});

it('will still save an address if for a previous income type', function () {
    $incomeToUpdate = Income::factory()
        ->previous()
        ->for(Application::factory()->consumerNonBorrowingSpouse())
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $data = IncomeFormData::fromIncome($incomeData = Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $incomeToUpdate->application->people->get(0)->id,
        ],
        assetValue: null,
        ownedOutright: false,
        liabilityDetails: []
    );

    (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate->refresh(),
        $data
    ));

    expect($incomeToUpdate->address->refresh())
        ->street_number->toBe($incomeData->address->street_number)
        ->street_name->toBe($incomeData->address->street_name)
        ->street_type->toBe($incomeData->address->street_type)
        ->suburb->toBe($incomeData->address->suburb)
        ->state->toBe($incomeData->address->state)
        ->postcode->toBe($incomeData->address->postcode);
});

it('will reset existing asset and liabilities created if changed to a previous income type', function () {
    $incomeToUpdate = Income::factory()
        ->previous()
        ->for(Application::factory()->consumerNonBorrowingSpouse())
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    FinancialObject::from($incomeToUpdate)
        ->addAsset(Asset::factory()->create([
            'asset_value' => 123.45,
        ]))
        ->addExpense(
            Expense::factory()->create(),
            Liability::factory()->create()
        )->attachParties([
            $person = $incomeToUpdate->application->people->get(0),
        ]);

    expect($incomeToUpdate->refresh())
        ->assets->count()->toBe(1)
        ->assets->first()->asset_value->toBe(123.45)
        ->assets->first()->liabilities->count()->toBe(1);

    $data = IncomeFormData::fromIncome($incomeData = Income::factory()
        ->for(Address::factory()->business())
        ->create([
            'kind_id' => Kinds\Income::otherIncome()->value,
        ]));

    $data->individualIncomeRentalAssetDetails = new IndividualIncomeRentalAssetDetailsData(
        assignedTo: [
            $person->id,
        ],
        assetValue: null,
        ownedOutright: false,
        liabilityDetails: []
    );

    (new SaveIncomeRentalDetails())->__invoke(new IncomeFormTraveller(
        $incomeToUpdate,
        $data
    ));

    expect($incomeToUpdate->refresh())
        ->assets->count()->toBe(0)
        ->address->addressLine1->toBe($incomeData->address->addressLine1);

    expect(FinancialObject::from($incomeToUpdate))
        ->asset->toBeNull()
        ->liabilities->toBeEmpty()
        ->expenses->toBeEmpty();
});
