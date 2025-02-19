<?php

declare(strict_types=1);

namespace Tests\Feature\Support\FinancialObjects;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\FinancialObjects\FinancialObjectException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe('creating a financial object', function () {
    it('creates a financial objects from idealistic financial data', function () {
        expect(FinancialObject::from(investmentProperty()))
            ->asset->kind_id->toBe(Kinds\Asset::investmentProperty()->value)
            ->income->kind_id->toBe(Kinds\Income::rentalIncome()->value)
            ->liabilities->toHaveCount(2)
            ->liabilities->get(0)->kind_id->toBe(Kinds\Liability::mortgageInvestment()->value)
            ->liabilities->get(1)->kind_id->toBe(Kinds\Liability::mortgageInvestment()->value)
            ->expenses->toHaveCount(2)
            ->expenses->get(0)->kind_id->toBe(Kinds\Expense::mortgageInvestment()->value)
            ->expenses->get(1)->kind_id->toBe(Kinds\Expense::mortgageInvestment()->value);

        expect(FinancialObject::from(property()))
            ->asset->kind_id->toBe(Kinds\Asset::ownerOccupied()->value)
            ->income->toBeNull()
            ->liabilities->toHaveCount(1)
            ->liabilities->get(0)->kind_id->toBe(Kinds\Liability::mortgageOwnerOccupied()->value)
            ->expenses->toHaveCount(1)
            ->expenses->get(0)->kind_id->toBe(Kinds\Expense::mortgageOwnerOccupied()->value);

        expect(FinancialObject::from(carLoan()))
            ->asset->kind_id->toBe(Kinds\Asset::motorVehicle()->value)
            ->income->toBeNull()
            ->liabilities->toHaveCount(1)
            ->liabilities->get(0)->kind_id->toBe(Kinds\Liability::carLoan()->value)
            ->expenses->toHaveCount(1)
            ->expenses->get(0)->kind_id->toBe(Kinds\Expense::carLoan()->value);

        expect(FinancialObject::from(paygIncome()))
            ->asset->toBeNull()
            ->income->kind_id->toBe(Kinds\Income::PAYGEmployment()->value)
            ->liabilities->toBeEmpty()
            ->expenses->toBeEmpty();
    });

    it('creates financial object from partial data', function () {
        expect(FinancialObject::from(Liability::factory()->create()))
            ->asset->toBeNull()
            ->income->toBeNull()
            ->liabilities->toHaveCount(1)
            ->expenses->toBeEmpty();

        expect(FinancialObject::from(Expense::factory()->create()))
            ->asset->toBeNull()
            ->income->toBeNull()
            ->liabilities->toBeEmpty()
            ->expenses->toHaveCount(1);
    });

    it('creates a financial object collection from a collection of assets, liabilities, expenses and income collection', function () {
        expect(FinancialObject::collection(...$liabilities = Liability::factory()->count(5)->create()))
            ->toHaveCount(5)
            ->each->toBeInstanceOf(FinancialObject::class);

        expect(FinancialObject::collection(...$assets = Asset::factory()->count(5)->create()))
            ->toHaveCount(5)
            ->each->toBeInstanceOf(FinancialObject::class);

        expect(FinancialObject::collection(...$expenses = Expense::factory()->count(5)->create()))
            ->toHaveCount(5)
            ->each->toBeInstanceOf(FinancialObject::class);

        expect(FinancialObject::collection(...$incomes = Income::factory()->count(5)->create()))
            ->toHaveCount(5)
            ->each->toBeInstanceOf(FinancialObject::class);

        expect(FinancialObject::collection(...$assets->concat($liabilities)->concat($expenses)->concat($incomes)))
            ->toHaveCount(20)
            ->each->toBeInstanceOf(FinancialObject::class);
    });

    it('avoids duplication of entities if attach to an existing asset when creating a collection', function () {
        FinancialObject::empty()
            ->addAsset($asset = Asset::factory()->create())
            ->addLiability(
                liability: $liability = Liability::factory()->create(),
            )
            ->addLiability(
                liability: $liability2 = Liability::factory()->create(),
            );

        FinancialObject::empty()
            ->addAsset($asset2 = Asset::factory()->create())
            ->addLiability(
                liability: $liability3 = Liability::factory()->create(),
                attachedExpense: $expense = Expense::factory()->create()
            )->addIncome(
                income: $income = $income = Income::factory()->create(),
            );

        $orphanLiability = Liability::factory()->create([
            'kind_id' => (string) Kinds\Liability::mortgageOwnerOccupied(),
            'amount_owing' => 400_000,
            'amount_financed' => 420_000,
            'financial_institution' => (string) FinancialInstitution::other(),
            'other_institution' => 'Test',
        ]);

        expect(FinancialObject::collection(...[
            $asset,
            $asset2,
            $liability,
            $liability2,
            $liability3,
            $income,
            $orphanLiability,
            $expense,
        ])->count())->toBe(3);
    });
});

describe('fetching data from a financial object', function () {
    it('fetches the application attached to the financial object', function () {
        expect(FinancialObject::from($expense = Expense::factory()->withApplication()->create()))
            ->application()->id->toBe($expense->application->id);
    });

    it('fetches the application when the application is null', function () {
        expect(FinancialObject::from(investmentProperty()))
            ->application()->toBeNull();
    });

    it('does not fetch the person attached to an income as this relationship is for income splits', function () {
        $person = Person::factory()
            ->hasAttached($income = paygIncome())
            ->create();

        expect(FinancialObject::from($income)->people())
            ->toBeEmpty();
    });

    it('fetches the people attached to a home loan', function () {
        $person1 = Person::factory()->create();

        $person2 = Person::factory()->create();

        $asset = property();

        $asset->people()->saveMany([
            $person1,
            $person2,
        ]);

        expect(FinancialObject::from($asset)->people())
            ->toHaveCount(2)
            ->pluck('id')->toArray()->toEqualCanonicalizing([
                $person1->id,
                $person2->id,
            ]);
    });

    it('fetches businesses attached to an object', function () {
        $business = Business::factory()->create();

        $income = property();

        $income->businesses()->save($business);

        expect(FinancialObject::from($income)->businesses())
            ->toHaveCount(1)
            ->get(0)->id->toBe($business->id);
    });

    it('returns null when there is no address', function () {
        $financialObject = FinancialObject::from(Liability::factory()->create());

        expect($financialObject)
            ->address()->toBeNull()
            ->asset->address->toBeNull()
            ->income->address->toBeNull()
            ->expenses->map->address->filter()->toBeEmpty();
    });
});

describe('attaching entities to the financial object', function () {
    it('attaches a person to the financial object', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachParty($person = Person::factory()->create());

        expect($financialObject)
            ->asset->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person->id,
            ])
            ->income->people->toBeEmpty()
            ->liabilities->flatMap->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person->id,
                $person->id,
            ])
            ->expenses->flatMap->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person->id,
                $person->id,
            ]);
    });

    it('does not attach a person twice', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachParty($person = Person::factory()->create())
            ->attachParty($person)
            ->attachParty($person);

        expect($financialObject)
            ->asset->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person->id,
            ])
            ->income->people->toBeEmpty()
            ->liabilities->flatMap->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person->id,
                $person->id,
            ])
            ->expenses->flatMap->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person->id,
                $person->id,
            ]);
    });

    it('attaches a person to a partial financial object', function () {
        $financialObject = FinancialObject::from(Liability::factory()->create())
            ->attachParty($person = Person::factory()->create());

        expect($financialObject)
            ->asset->toBeNull()
            ->income->toBeNull()
            ->liabilities->flatMap->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person->id,
            ])
            ->expenses->toBeEmpty();
    });

    it('attaches a business to the financial object', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachParty($business = Business::factory()->create());

        expect($financialObject)
            ->asset->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business->id,
            ])
            ->income->businesses->toBeEmpty()
            ->liabilities->flatMap->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business->id,
                $business->id,
            ])
            ->expenses->flatMap->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business->id,
                $business->id,
            ]);
    });

    it('does not attach a business twice', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachParty($business = Business::factory()->create())
            ->attachParty($business)
            ->attachParty($business);

        expect($financialObject)
            ->asset->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business->id,
            ])
            ->income->businesses->toBeEmpty()
            ->liabilities->flatMap->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business->id,
                $business->id,
            ])
            ->expenses->flatMap->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business->id,
                $business->id,
            ]);
    });

    it('attaches a business to a partial financial object', function () {
        $financialObject = FinancialObject::from(Liability::factory()->create())
            ->attachParty($business = Business::factory()->create());

        expect($financialObject)
            ->asset->toBeNull()
            ->income->toBeNull()
            ->liabilities->flatMap->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business->id,
            ])
            ->expenses->toBeEmpty();
    });

    it('attaches an address to the financial object', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachAddress($address = Address::factory()->create());

        expect($financialObject)
            ->address()->id->toBe($address->id)
            ->asset->address->id->toBe($address->id)
            ->income->address->id->toBe($address->id)
            ->expenses->map->address->pluck('id')->toArray()->toEqualCanonicalizing([
                $address->id,
                $address->id,
            ]);
    });

    it('overrides an address', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachAddress($address = Address::factory()->create())
            ->attachAddress($address2 = Address::factory()->create());

        expect($financialObject)
            ->address()->id->toBe($address2->id)
            ->asset->address->id->toBe($address2->id)
            ->income->address->id->toBe($address2->id)
            ->expenses->map->address->pluck('id')->toArray()->toEqualCanonicalizing([
                $address2->id,
                $address2->id,
            ]);
    });

    it('does not attach an address to an empty financial object', function () {
        $financialObject = FinancialObject::from(Liability::factory()->create())
            ->attachAddress($address = Address::factory()->create());

        expect($financialObject)
            ->address()->toBeNull()
            ->asset->toBeNull()
            ->income->toBeNull()
            ->expenses->toBeEmpty();
    });

    it('detaches a person from the financial object', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachParty($person1 = Person::factory()->create())
            ->attachParty($person2 = Person::factory()->create())
            ->detachApplicant($person1);

        expect($financialObject)
            ->people()->toHaveCount(1)
            ->people()->get(0)->id->toBe($person2->id)
            ->asset->people->toHaveCount(1)
            ->asset->people->get(0)->id->toBe($person2->id)
            ->liabilities->flatMap->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person2->id,
                $person2->id,
            ])
            ->expenses->flatMap->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person2->id,
                $person2->id,
            ]);
    });

    it('detaches a person from an empty financial object', function () {
        $financialObject = FinancialObject::from(Liability::factory()->create())
            ->attachParty($person1 = Person::factory()->create())
            ->attachParty($person2 = Person::factory()->create())
            ->detachApplicant($person1);

        expect($financialObject)
            ->people()->toHaveCount(1)
            ->people()->get(0)->id->toBe($person2->id)
            ->liabilities->flatMap->people->pluck('id')->toArray()->toEqualCanonicalizing([
                $person2->id,
            ]);
    });

    it('detaches a business from the financial object', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachParty($business1 = Business::factory()->create())
            ->attachParty($business2 = Business::factory()->create())
            ->detachApplicant($business1);

        expect($financialObject)
            ->businesses()->toHaveCount(1)
            ->businesses()->get(0)->id->toBe($business2->id)
            ->asset->businesses->toHaveCount(1)
            ->asset->businesses->get(0)->id->toBe($business2->id)
            ->liabilities->flatMap->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business2->id,
                $business2->id,
            ])
            ->expenses->flatMap->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business2->id,
                $business2->id,
            ]);
    });

    it('detaches a business from an empty financial object', function () {
        $financialObject = FinancialObject::from(Expense::factory()->create())
            ->attachParty($business1 = Business::factory()->create())
            ->attachParty($business2 = Business::factory()->create())
            ->detachApplicant($business1);

        expect($financialObject)
            ->businesses()->toHaveCount(1)
            ->businesses()->get(0)->id->toBe($business2->id)
            ->expenses->flatMap->businesses->pluck('id')->toArray()->toEqualCanonicalizing([
                $business2->id,
            ]);
    });

    it('detaches an address from the financial object', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->attachAddress($address = Address::factory()->create())
            ->detachAddress();

        expect($financialObject)
            ->address()->toBeNull()
            ->asset->address->toBeNull()
            ->income->address->toBeNull()
            ->expenses->map->address->filter()->toBeEmpty();
    });
});

describe('adding financial data to the entities', function () {
    it('adds an asset to an income', function () {
        $financialObject = FinancialObject::from(Income::factory()->create([
            'kind_id' => Kinds\Income::superannuation()->value,
        ]))
            ->addAsset($asset = Asset::factory()->create([
                'kind_id' => Kinds\Asset::superannuation()->value,
            ]));

        expect($financialObject)
            ->asset->id->toBe($asset->id)
            ->income->assets->first()->id->toBe($asset->id);
    });

    it('adds an asset to a liability', function () {
        $financialObject = FinancialObject::from(Liability::factory()->create([
            'kind_id' => Kinds\Liability::mortgageInvestment()->value,
        ]))
            ->addAsset($asset = Asset::factory()->create([
                'kind_id' => Kinds\Asset::investmentProperty()->value,
            ]));

        expect($financialObject)
            ->asset->id->toBe($asset->id)
            ->liabilities->first()->assets->first()->id->toBe($asset->id);
    });

    it('adds the address from the asset to the financial object if it has none', function () {
        $financialObject = FinancialObject::from(Income::factory()->create([
            'kind_id' => Kinds\Income::superannuation()->value,
        ]))
            ->addAsset($asset = Asset::factory()
                ->for($address = Address::factory()->create())
                ->create([
                    'kind_id' => Kinds\Asset::superannuation()->value,
                ])
            );

        expect($financialObject)
            ->asset->id->toBe($asset->id)
            ->income->assets->first()->id->toBe($asset->id)
            ->income->address->id->toBe($address->id)
            ->address()->id->toBe($address->id);
    });

    it('adds people, businesses, and address to the asset from the financial object', function () {
        $financialObject = FinancialObject::from(
            Liability::factory()
                ->hasAttached($person = Person::factory()->create())
                ->hasAttached($business = Business::factory()->create())
                ->for($application = Application::factory()->create())
                ->create()
        )->addAsset(
            Asset::factory()
                ->hasAttached(Person::factory()->create())
                ->hasAttached(Business::factory()->create())
                ->for(Application::factory()->create())
                ->create()
        );

        expect($financialObject)
            ->asset->people->toHaveCount(1)
            ->asset->people->first()->id->toBe($person->id)
            ->asset->businesses->toHaveCount(1)
            ->asset->businesses->first()->id->toBe($business->id)
            ->asset->application->id->toBe($application->id);
    });

    it('adds the assets people, businesses, and application if the financial object has none.', function () {
        $financialObject = FinancialObject::from(
            Liability::factory()
                ->create()
        )->addAsset(
            Asset::factory()
                ->hasAttached($person = Person::factory()->create())
                ->hasAttached($business = Business::factory()->create())
                ->for($application = Application::factory()->create())
                ->create()
        );

        expect($financialObject)
            ->liabilities->first()->people->toHaveCount(1)
            ->liabilities->first()->people->first()->id->toBe($person->id)
            ->liabilities->first()->businesses->toHaveCount(1)
            ->liabilities->first()->businesses->first()->id->toBe($business->id)
            ->liabilities->first()->application->id->toBe($application->id)
            ->asset->people->toHaveCount(1)
            ->asset->people->first()->id->toBe($person->id)
            ->asset->businesses->toHaveCount(1)
            ->asset->businesses->first()->id->toBe($business->id)
            ->asset->application->id->toBe($application->id);
    });

    it('adds the address to the asset from the financial object', function () {
        $financialObject = FinancialObject::from(Income::factory()->for($address = Address::factory()->create())->create([
            'kind_id' => Kinds\Income::superannuation()->value,
        ]))
            ->addAsset($asset = Asset::factory()
                ->create([
                    'kind_id' => Kinds\Asset::superannuation()->value,
                ])
            );

        expect($financialObject)
            ->asset->id->toBe($asset->id)
            ->asset->address->id->toBe($address->id)
            ->income->address->id->toBe($address->id)
            ->address()->id->toBe($address->id);
    });

    it('adds an income to an asset', function () {
        $financialObject = FinancialObject::from($asset = Asset::factory()->create())
            ->addIncome($income = Income::factory()->create());

        expect($financialObject)
            ->income->id->toBe($income->id)
            ->asset->id->toBe($asset->id);
    });

    it('adds the address from the income to a financial object without one', function () {
        $financialObject = FinancialObject::from(Asset::factory()->create())
            ->addIncome(Income::factory()->for($address = Address::factory()->create())->create());

        expect($financialObject)
            ->income->address->id->toBe($address->id)
            ->asset->address->id->toBe($address->id);
    });

    it('adds the financial objects address to the income', function () {
        $financialObject = FinancialObject::from($asset = Asset::factory()->for($address = Address::factory()->create())->create([
            'kind_id' => Kinds\Asset::superannuation()->value,
        ]))
            ->addIncome($income = Income::factory()
                ->create([
                    'kind_id' => Kinds\Income::superannuation()->value,
                ])
            );

        expect($financialObject)
            ->asset->id->toBe($asset->id)
            ->income->id->toBe($income->id)
            ->asset->address->id->toBe($address->id)
            ->income->address->id->toBe($address->id)
            ->address()->id->toBe($address->id);
    });

    it('adds people and businesses to the income', function () {
        $financialObject = FinancialObject::from(
            Asset::factory()
                ->hasAttached($person = Person::factory()->create())
                ->hasAttached($business = Business::factory()->create())
                ->for($application = Application::factory()->create())
                ->create()
        )->addIncome(
            Income::factory()
                ->hasAttached(Person::factory()->create())
                ->hasAttached(Business::factory()->create())
                ->for(Application::factory()->create())
                ->create()
        );

        expect($financialObject)
            ->income->people->toHaveCount(1)
            ->income->people->first()->id->toBe($person->id)
            ->income->businesses->toHaveCount(1)
            ->income->businesses->first()->id->toBe($business->id)
            ->income->application->id->toBe($application->id);
    });

    it('adds the people and businesses from the income if the financial object has none', function () {
        $financialObject = FinancialObject::from(
            Asset::factory()
                ->create()
        )->addIncome(
            Income::factory()
                ->hasAttached($person = Person::factory()->create())
                ->hasAttached($business = Business::factory()->create())
                ->for($application = Application::factory()->create())
                ->create()
        );

        expect($financialObject)
            ->income->people->toHaveCount(1)
            ->income->people->first()->id->toBe($person->id)
            ->income->businesses->toHaveCount(1)
            ->income->businesses->first()->id->toBe($business->id)
            ->income->application->id->toBe($application->id)
            ->asset->people->toHaveCount(1)
            ->asset->people->first()->id->toBe($person->id)
            ->asset->businesses->toHaveCount(1)
            ->asset->businesses->first()->id->toBe($business->id)
            ->asset->application->id->toBe($application->id);
    });

    it('adds a liability to a financial object', function () {
        $financialObject = FinancialObject::from(Asset::factory()->create())
            ->addLiability($liability = Liability::factory()->create())
            ->addLiability($liability)
            ->addLiability($liability2 = Liability::factory()->create());

        expect($financialObject)
            ->asset->liabilities->toHaveCount(2)
            ->asset->liabilities->first()->id->toBe($liability->id)
            ->asset->liabilities->last()->id->toBe($liability2->id)
            ->liabilities->toHaveCount(2)
            ->liabilities->first()->id->toBe($liability->id)
            ->liabilities->last()->id->toBe($liability2->id);
    });

    it('adds a liability to a related expense', function () {
        $financialObject = FinancialObject::from($expense = Expense::factory()->create())
            ->addLiability($liability = Liability::factory()->create(), $expense);

        expect($financialObject)
            ->expenses->first()->liabilities->toHaveCount(1)
            ->expenses->first()->liabilities->first()->id->toBe($liability->id)
            ->liabilities->toHaveCount(1)
            ->liabilities->first()->id->toBe($liability->id);
    });

    it('adds a liability to a related expense that is not attached to the financial object', function () {
        $financialObject = FinancialObject::from($asset = Asset::factory()->create())
            ->addLiability(
                $liability = Liability::factory()->create(),
                $expense = Expense::factory()->create()
            );

        expect($financialObject)
            ->asset->liabilities->toHaveCount(1)
            ->asset->liabilities->first()->id->toBe($liability->id)
            ->expenses->first()->liabilities->toHaveCount(1)
            ->expenses->first()->liabilities->first()->id->toBe($liability->id)
            ->liabilities->toHaveCount(1)
            ->liabilities->first()->id->toBe($liability->id);
    });

    it('adds the address to the liability which is really the expense', function () {
        $asset = Asset::factory()
            ->for($address = Address::factory()->create())
            ->create();

        $financialObject = FinancialObject::from($asset)
            ->addLiability(
                $liability = Liability::factory()->create(),
                $expense = Expense::factory()->create()
            );

        expect($financialObject)
            ->address()->id->toBe($address->id)
            ->expenses->get(0)->address->id->toBe($address->id);
    });

    it('adds the address from the liability when the financial object has none', function () {
        $asset = Asset::factory()
            ->create();

        $financialObject = FinancialObject::from($asset)
            ->addLiability(
                $liability = Liability::factory()->create(),
                $expense = Expense::factory()
                    ->for($address = Address::factory()->create())
                    ->create()
            );

        expect($financialObject)
            ->address()->id->toBe($address->id)
            ->expenses->get(0)->address->id->toBe($address->id);
    });

    it('adds the people, businesses, and application to the liability', function () {
        $asset = Asset::factory()
            ->for($application = Application::factory()->create())
            ->hasAttached($person = Person::factory()->create())
            ->hasAttached($business = Business::factory()->create())
            ->create();

        $financialObject = FinancialObject::from($asset)
            ->addLiability(
                $liability = Liability::factory()->create(),
                $expense = Expense::factory()->create()
            );

        expect($financialObject)
            ->liabilities->first()->application->id->toBe($application->id)
            ->liabilities->first()->people->toHaveCount(1)
            ->liabilities->first()->people->first()->id->toBe($person->id)
            ->liabilities->first()->businesses->toHaveCount(1)
            ->liabilities->first()->businesses->first()->id->toBe($business->id)
            ->expenses->first()->application->id->toBe($application->id)
            ->expenses->first()->people->toHaveCount(1)
            ->expenses->first()->people->first()->id->toBe($person->id)
            ->expenses->first()->businesses->toHaveCount(1)
            ->expenses->first()->businesses->first()->id->toBe($business->id);
    });

    it('adds the liabilities people, businesses, and application to the financial object when it has none', function () {
        $asset = Asset::factory()
            ->create();

        $financialObject = FinancialObject::from($asset)
            ->addLiability(
                $liability = Liability::factory()
                    ->for($application = Application::factory()->create())
                    ->hasAttached($person = Person::factory()->create())
                    ->hasAttached($business = Business::factory()->create())
                    ->create(),
                $expense = Expense::factory()->create()
            );

        expect($financialObject)
            ->asset->application->id->toBe($application->id)
            ->asset->people->toHaveCount(1)
            ->asset->people->first()->id->toBe($person->id)
            ->asset->businesses->toHaveCount(1)
            ->asset->businesses->first()->id->toBe($business->id);
    });

    it('adds an expense to a liability on a financial object', function () {
        $financialObject = FinancialObject::from($asset = Asset::factory()->create())
            ->addLiability(
                $liability = Liability::factory()->create(),
            )
            ->addExpense(
                $expense = Expense::factory()->create(),
                $liability
            );

        expect($financialObject)
            ->asset->liabilities->toHaveCount(1)
            ->asset->liabilities->first()->id->toBe($liability->id)
            ->expenses->first()->liabilities->toHaveCount(1)
            ->expenses->first()->liabilities->first()->id->toBe($liability->id)
            ->liabilities->toHaveCount(1)
            ->liabilities->first()->id->toBe($liability->id);
    });

    it('adds an expense and a liability to a financial object', function () {
        $financialObject = FinancialObject::from($asset = Asset::factory()->create())
            ->addExpense(
                $expense = Expense::factory()->create(),
                $liability = Liability::factory()->create(),
            );

        expect($financialObject)
            ->asset->liabilities->toHaveCount(1)
            ->asset->liabilities->first()->id->toBe($liability->id)
            ->expenses->first()->liabilities->toHaveCount(1)
            ->expenses->first()->liabilities->first()->id->toBe($liability->id)
            ->liabilities->toHaveCount(1)
            ->liabilities->first()->id->toBe($liability->id);
    });

    it('adds the address, people, business, and application to the expense', function () {
        $asset = Asset::factory()
            ->for($address = Address::factory()->create())
            ->for($application = Application::factory()->create())
            ->hasAttached($person = Person::factory()->create())
            ->hasAttached($business = Business::factory()->create())
            ->create();

        $financialObject = FinancialObject::from($asset)
            ->addExpense(
                $expense = Expense::factory()->create(),
                $liability = Liability::factory()->create(),
            );

        expect($financialObject)
            ->address()->id->toBe($address->id)
            ->liabilities->first()->application->id->toBe($application->id)
            ->liabilities->first()->people->toHaveCount(1)
            ->liabilities->first()->people->first()->id->toBe($person->id)
            ->liabilities->first()->businesses->toHaveCount(1)
            ->liabilities->first()->businesses->first()->id->toBe($business->id)
            ->expenses->first()->address->id->toBe($address->id)
            ->expenses->first()->application->id->toBe($application->id)
            ->expenses->first()->people->toHaveCount(1)
            ->expenses->first()->people->first()->id->toBe($person->id)
            ->expenses->first()->businesses->toHaveCount(1)
            ->expenses->first()->businesses->first()->id->toBe($business->id);
    });

    it('adds the address, people, business, and application from the expense when the financial object has none', function () {
        $asset = Asset::factory()->create();

        $financialObject = FinancialObject::from($asset)
            ->addExpense(
                $expense = Expense::factory()
                    ->for($address = Address::factory()->create())
                    ->for($application = Application::factory()->create())
                    ->hasAttached($person = Person::factory()->create())
                    ->hasAttached($business = Business::factory()->create())
                    ->create(),
                $liability = Liability::factory()->create(),
            );

        expect($financialObject)
            ->address()->id->toBe($address->id)
            ->liabilities->first()->application->id->toBe($application->id)
            ->liabilities->first()->people->toHaveCount(1)
            ->liabilities->first()->people->first()->id->toBe($person->id)
            ->liabilities->first()->businesses->toHaveCount(1)
            ->liabilities->first()->businesses->first()->id->toBe($business->id)
            ->expenses->first()->address->id->toBe($address->id)
            ->expenses->first()->application->id->toBe($application->id)
            ->expenses->first()->people->toHaveCount(1)
            ->expenses->first()->people->first()->id->toBe($person->id)
            ->expenses->first()->businesses->toHaveCount(1)
            ->expenses->first()->businesses->first()->id->toBe($business->id);
    });

    it('adds the address, people, business, and application from the liability of the expense when the financial object has none', function () {
        $asset = Asset::factory()->create();

        $financialObject = FinancialObject::from($asset)
            ->addExpense(
                $expense = Expense::factory()
                    ->for($address = Address::factory()->create())
                    ->create(),
                $liability = Liability::factory()
                    ->for($application = Application::factory()->create())
                    ->hasAttached($person = Person::factory()->create())
                    ->hasAttached($business = Business::factory()->create())
                    ->create()
            );

        expect($financialObject)
            ->address()->id->toBe($address->id)
            ->liabilities->first()->application->id->toBe($application->id)
            ->liabilities->first()->people->toHaveCount(1)
            ->liabilities->first()->people->first()->id->toBe($person->id)
            ->liabilities->first()->businesses->toHaveCount(1)
            ->liabilities->first()->businesses->first()->id->toBe($business->id)
            ->expenses->first()->address->id->toBe($address->id)
            ->expenses->first()->application->id->toBe($application->id)
            ->expenses->first()->people->toHaveCount(1)
            ->expenses->first()->people->first()->id->toBe($person->id)
            ->expenses->first()->businesses->toHaveCount(1)
            ->expenses->first()->businesses->first()->id->toBe($business->id);
    });

    it('can build a financial object with EVERYTHING', function () {
        $asset = Asset::factory()->create();
        $income = Income::factory()->create();
        $liability1 = Liability::factory()->create();
        $expense1 = Expense::factory()->create();
        $liability2 = Liability::factory()->create();
        $expense2 = Expense::factory()->create();
        $application = Application::factory()->create();
        $address = Address::factory()->create();
        $person1 = Person::factory()->create();
        $person2 = Person::factory()->create();
        $business1 = Business::factory()->create();
        $business2 = Business::factory()->create();

        $financialObject = FinancialObject::empty()
            ->addAsset($asset)
            ->addIncome($income)
            ->addLiability(
                $liability1,
                $expense1
            )
            ->addLiability(
                $liability2,
                $expense2
            )
            ->attachApplication($application)
            ->attachAddress($address)
            ->attachParty($person1)
            ->attachParty($person2)
            ->attachParty($business1)
            ->attachParty($business2);

        // Add everything a second time to ensure we don't duplicate relationships.
        $financialObject = $financialObject
            ->addLiability(
                $liability1,
                $expense1
            )
            ->addLiability(
                $liability2,
                $expense2)
            ->attachApplication($application)
            ->attachAddress($address)
            ->attachParty($person1)
            ->attachParty($person2)
            ->attachParty($business1)
            ->attachParty($business2);

        expect($financialObject)
            ->asset->id->toBe($asset->id)
            ->asset->address->id->toBe($address->id)
            ->asset->incomes->toHaveCount(1)
            ->asset->incomes->get(0)->id->toBe($income->id)
            ->asset->liabilities->toHaveCount(2)
            ->asset->liabilities->get(0)->id->toBe($liability1->id)
            ->asset->liabilities->get(1)->id->toBe($liability2->id)
            ->asset->expenses->toHaveCount(0)
            ->asset->application->id->toBe($application->id)
            ->asset->people->toHaveCount(2)
            ->asset->people->get(0)->id->toBe($person1->id)
            ->asset->people->get(1)->id->toBe($person2->id)
            ->asset->businesses->toHaveCount(2)
            ->asset->businesses->get(0)->id->toBe($business1->id)
            ->asset->businesses->get(1)->id->toBe($business2->id)
            ->income->id->toBe($income->id)
            ->income->address->id->toBe($address->id)
            ->income->assets->toHaveCount(1)
            ->income->assets->get(0)->id->toBe($asset->id)
            ->income->application->id->toBe($application->id)
            ->income->people->toBeEmpty()
            ->income->businesses->toBeEmpty()
            ->liabilities->toHaveCount(2)
            ->liabilities->get(0)->id->toBe($liability1->id)
            ->liabilities->get(0)->assets->toHaveCount(1)
            ->liabilities->get(0)->assets->get(0)->id->toBe($asset->id)
            ->liabilities->get(0)->expenses->toHaveCount(1)
            ->liabilities->get(0)->expenses->get(0)->id->toBe($expense1->id)
            ->liabilities->get(0)->application->id->toBe($application->id)
            ->liabilities->get(0)->people->toHaveCount(2)
            ->liabilities->get(0)->people->get(0)->id->toBe($person1->id)
            ->liabilities->get(0)->people->get(1)->id->toBe($person2->id)
            ->liabilities->get(0)->businesses->toHaveCount(2)
            ->liabilities->get(0)->businesses->get(0)->id->toBe($business1->id)
            ->liabilities->get(0)->businesses->get(1)->id->toBe($business2->id)
            ->liabilities->get(1)->id->toBe($liability2->id)
            ->liabilities->get(1)->assets->toHaveCount(1)
            ->liabilities->get(1)->assets->get(0)->id->toBe($asset->id)
            ->liabilities->get(1)->expenses->toHaveCount(1)
            ->liabilities->get(1)->expenses->get(0)->id->toBe($expense2->id)
            ->liabilities->get(1)->application->id->toBe($application->id)
            ->liabilities->get(1)->people->toHaveCount(2)
            ->liabilities->get(1)->people->get(0)->id->toBe($person1->id)
            ->liabilities->get(1)->people->get(1)->id->toBe($person2->id)
            ->liabilities->get(1)->businesses->toHaveCount(2)
            ->liabilities->get(1)->businesses->get(0)->id->toBe($business1->id)
            ->liabilities->get(1)->businesses->get(1)->id->toBe($business2->id)
            ->expenses->toHaveCount(2)
            ->expenses->get(0)->id->toBe($expense1->id)
            ->expenses->get(0)->address->id->toBe($address->id)
            ->expenses->get(0)->liabilities->toHaveCount(1)
            ->expenses->get(0)->liabilities->get(0)->id->toBe($liability1->id)
            ->expenses->get(0)->application->id->toBe($application->id)
            ->expenses->get(0)->people->toHaveCount(2)
            ->expenses->get(0)->people->get(0)->id->toBe($person1->id)
            ->expenses->get(0)->people->get(1)->id->toBe($person2->id)
            ->expenses->get(0)->businesses->toHaveCount(2)
            ->expenses->get(0)->businesses->get(0)->id->toBe($business1->id)
            ->expenses->get(0)->businesses->get(1)->id->toBe($business2->id)
            ->expenses->get(1)->id->toBe($expense2->id)
            ->expenses->get(1)->address->id->toBe($address->id)
            ->expenses->get(1)->liabilities->toHaveCount(1)
            ->expenses->get(1)->liabilities->get(0)->id->toBe($liability2->id)
            ->expenses->get(1)->application->id->toBe($application->id)
            ->expenses->get(1)->people->toHaveCount(2)
            ->expenses->get(1)->people->get(0)->id->toBe($person1->id)
            ->expenses->get(1)->people->get(1)->id->toBe($person2->id)
            ->expenses->get(1)->businesses->toHaveCount(2)
            ->expenses->get(1)->businesses->get(0)->id->toBe($business1->id)
            ->expenses->get(1)->businesses->get(1)->id->toBe($business2->id);
    });
});

describe('checking constraints on financial objects', function () {
    it('fails if there is already an asset on the financial object', function () {
        FinancialObject::from(carLoan())->addAsset(Asset::factory()->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::ASSET_ALREADY_EXISTS
    );

    it('fails when adding an asset to an expense', function () {
        FinancialObject::from(Expense::factory()->create())->addAsset(Asset::factory()->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::DETACHED_ENTITY
    );

    it('fails if an income exists on the financial object', function () {
        $financialObject = FinancialObject::from(investmentProperty())
            ->addIncome(Income::factory()->for($address = Address::factory()->create())->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::INCOME_ALREADY_EXISTS
    );

    it('fails if there is no asset to attach the income to for a liability', function () {
        FinancialObject::from(Liability::factory()->create())
            ->addIncome(Income::factory()->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::DETACHED_ENTITY
    );

    it('fails if there is no asset to attach the income to for an expense', function () {
        FinancialObject::from(Expense::factory()->create())
            ->addIncome(Income::factory()->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::DETACHED_ENTITY
    );

    it('fails if there is no asset to add the liability to', function () {
        $financialObject = FinancialObject::from(Income::factory()->create())
            ->addLiability(Liability::factory()->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::DETACHED_ENTITY
    );

    it('fails if adding a liability to a non-empty object', function () {
        $financialObject = FinancialObject::from(Liability::factory()->create())
            ->addLiability(Liability::factory()->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::DETACHED_ENTITY
    );

    it('fails if adding an expense to a non-empty object', function () {
        $financialObject = FinancialObject::from(Expense::factory()->create())
            ->addExpense(Expense::factory()->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::DETACHED_ENTITY
    );

    it('requires a liability when the financial object has other data in it', function () {
        FinancialObject::from(Expense::factory()->create())
            ->addExpense(Expense::factory()->create());
    })->throws(
        exception: FinancialObjectException::class,
        exceptionCode: FinancialObjectException::DETACHED_ENTITY
    );

    it('allows adding liability to asset', fn (callable $builder) => $builder())
        ->throwsNoExceptions()
        ->with([
            'other asset liability => agricultural machinery asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::agriculturalMachinery()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => yellow goods asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::yellowGoods()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => industrial plant lathes asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::industrialPlantLathesEtc()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => material handling fork lifts asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::materialHandlingForkLiftsEtc()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => office equipment copiers asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::officeEquipmentCopiersEtc()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => computer hardware asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::computerHardware()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => POS systems asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::POSSystems()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => solar equipment asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::solarEquipment()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => other not listed asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::otherNotListed()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => prime mover asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::primeMover()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => rigid truck 45t asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::rigidTruck45t()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => trailer truck asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::rigidTruck45t()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
            'other asset liability => crane asset' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::rigidTruck45t()->value,
                ]))->addLiability(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::otherAssetLoan()->value,
                ])),
            ],
        ]);

    it('fails to add entities that do not conform to the financial object kind mappings', fn (callable $builder) => $builder())
        ->throws(
            exception: FinancialObjectException::class,
            exceptionCode: FinancialObjectException::INVALID_KIND_MAPPING
        )
        ->with([
            'Asset to Liability' => [
                fn () => FinancialObject::from(investmentProperty())
                    ->addExpense(
                        Expense::factory()->create([
                            'kind_id' => Kinds\Expense::HECSHelp()->value,
                        ]),
                        Liability::factory()->create([
                            'kind_id' => Kinds\Liability::HECSHELP()->value,
                        ])
                    ),
            ],
            'Liability to Asset' => [
                fn () => FinancialObject::from(Liability::factory()->create([
                    'kind_id' => Kinds\Liability::mortgageInvestment()->value,
                ]))
                    ->addAsset(Asset::factory()->create([
                        'kind_id' => Kinds\Asset::boat()->value,
                    ])),
            ],
            'Liability to Expense' => [
                fn () => FinancialObject::from(investmentProperty())
                    ->addExpense(
                        Expense::factory()->create([
                            'kind_id' => Kinds\Expense::HECSHelp()->value,
                        ]),
                        Liability::factory()->create([
                            'kind_id' => Kinds\Liability::mortgageInvestment()->value,
                        ])
                    ),
            ],
            'Expense to Liability' => [
                fn () => FinancialObject::from(investmentProperty())
                    ->addLiability(
                        Liability::factory()->create([
                            'kind_id' => Kinds\Liability::mortgageInvestment()->value,
                        ]),
                        Expense::factory()->create([
                            'kind_id' => Kinds\Expense::HECSHelp()->value,
                        ]),
                    ),
            ],
            'Asset to Income' => [
                fn () => FinancialObject::from(Asset::factory()->create([
                    'kind_id' => Kinds\Asset::motorVehicle()->value,
                ]))
                    ->addIncome(Income::factory()->create([
                        'kind_id' => Kinds\Income::parentingPayments()->value,
                    ])),
            ],
            'Income to Asset' => [
                fn () => FinancialObject::from(Income::factory()->create([
                    'kind_id' => Kinds\Income::PAYGEmployment()->value,
                ]))
                    ->addAsset(Asset::factory()->create([
                        'kind_id' => Kinds\Asset::boat()->value,
                    ])),
            ],
        ]);
});

describe('FinancialObject::assetOwnership()', function () {
    it('can set asset ownership through the AssetOwnership proxy', function () {
        $asset = Asset::factory()->create();

        FinancialObject::from($asset)->assetOwnership()->setOwnedOutright();

        expect($asset->expenses)->toHaveCount(1);
    });
});

describe('FinancialObject::incomeSplit()', function () {
    it('can split income by proxying to IncomeSplit', function () {
        $application = Application::factory()->create();
        $income = $application->incomes()->save(Income::factory()->create());
        $primary = $application->people()->save(Person::factory()->applicant()->create());
        $secondary = $application->people()->save(Person::factory()->nonPrimaryApplicant()->create());

        FinancialObject::from($income)->incomeSplit()->split(60);

        expect($income->primary_income_split)->toBe(60);

        expect($income->people)
            ->toHaveCount(2)
            ->pluck('id')->toArray()->toEqualCanonicalizing([
                $primary->id,
                $secondary->id,
            ]);
    });
});

function paygIncome(): Income
{
    return Income::factory()->create([
        'kind_id' => Kinds\Income::PAYGEmployment()->value,
    ]);
}

function investmentProperty(): Asset
{
    $asset = Asset::factory()->create([
        'kind_id' => Kinds\Asset::investmentProperty()->value,
    ]);

    Income::factory()
        ->hasAttached($asset)
        ->create([
            'kind_id' => Kinds\Income::rentalIncome()->value,
        ]);

    $liability1 = Liability::factory()
        ->hasAttached($asset)
        ->create([
            'financial_institution' => FinancialInstitution::westpac()->value,
            'kind_id' => Kinds\Liability::mortgageInvestment()->value,
        ]);

    Expense::factory()
        ->hasAttached($liability1)
        ->create([
            'kind_id' => Kinds\Expense::mortgageInvestment()->value,
        ]);

    $liability2 = Liability::factory()
        ->hasAttached($asset)
        ->create([
            'financial_institution' => FinancialInstitution::citibank()->value,
            'kind_id' => Kinds\Liability::mortgageInvestment()->value,
        ]);

    Expense::factory()
        ->hasAttached($liability2)
        ->create([
            'kind_id' => Kinds\Expense::mortgageInvestment()->value,
        ]);

    return $asset;
}

function property(): Asset
{
    $asset = Asset::factory()
        ->create([
            'kind_id' => Kinds\Asset::ownerOccupied()->value,
        ]);

    $liability = Liability::factory()
        ->hasAttached($asset)
        ->create([
            'kind_id' => Kinds\Liability::mortgageOwnerOccupied()->value,
        ]);

    Expense::factory()
        ->hasAttached($liability)
        ->create([
            'kind_id' => Kinds\Expense::mortgageOwnerOccupied()->value,
        ]);

    return $asset;
}

function carLoan(): Asset
{
    $asset = Asset::factory()
        ->create([
            'kind_id' => Kinds\Asset::motorVehicle()->value,
        ]);

    $liability = Liability::factory()
        ->hasAttached($asset)
        ->create([
            'kind_id' => Kinds\Liability::carLoan()->value,
        ]);

    Expense::factory()
        ->hasAttached($liability)
        ->create([
            'kind_id' => Kinds\Expense::carLoan()->value,
        ]);

    return $asset;
}
