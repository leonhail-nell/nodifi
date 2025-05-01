<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Actions\EnsureExpensesHaveLiabilities;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('creates a liability for an expense if required', function (
    Kinds\Expense $kind,
    Kinds\Liability $expectedLiabilityKind,
) {
    $application = Application::factory()
        ->commercialIndividual()
        ->create();

    $application->expenses()->delete();
    $application->liabilities()->delete();

    $application->expenses()->save(Expense::factory()->create([
        'kind_id' => (string) $kind,
    ]));

    $application = app(EnsureExpensesHaveLiabilities::class)->__invoke($application);

    expect($application->liabilities)->toHaveCount(1);

    expect($application->liabilities->first())
        ->kind_id->toBe((string) $expectedLiabilityKind)
        ->expenses->toHaveCount(1)
        ->expenses->first()->kind_id->toBe((string) $kind);
})->with([
    [fn () => Kinds\Expense::mortgageOwnerOccupied(), fn () => Kinds\Liability::mortgageOwnerOccupied()],
    [fn () => Kinds\Expense::creditCard(), fn () => Kinds\Liability::creditCard()],
    [fn () => Kinds\Expense::fuelCard(), fn () => Kinds\Liability::fuelCard()],
    [fn () => Kinds\Expense::lineOfCreditUnsecured(), fn () => Kinds\Liability::lineOfCreditUnsecured()],
    [fn () => Kinds\Expense::overdraft(), fn () => Kinds\Liability::overdraft()],
    [fn () => Kinds\Expense::storeCard(), fn () => Kinds\Liability::storeCard()],
    [fn () => Kinds\Expense::carLoan(), fn () => Kinds\Liability::carLoan()],
    [fn () => Kinds\Expense::equipmentFinance(), fn () => Kinds\Liability::otherLoan()],
    [fn () => Kinds\Expense::novatedLease(), fn () => Kinds\Liability::novatedLease()],
    [fn () => Kinds\Expense::otherAssetLoan(), fn () => Kinds\Liability::otherAssetLoan()],
    [fn () => Kinds\Expense::interestFreeFinance(), fn () => Kinds\Liability::interestFreeNonCard()],
    [fn () => Kinds\Expense::loanAsGuarantor(), fn () => Kinds\Liability::loanAsGuarantor()],
    [fn () => Kinds\Expense::otherLoan(), fn () => Kinds\Liability::otherLoan()],
    [fn () => Kinds\Expense::payDayLoan(), fn () => Kinds\Liability::payDayLoan()],
    [fn () => Kinds\Expense::unsecuredPersonalLoan(), fn () => Kinds\Liability::unsecuredPersonalLoan()],
    [fn () => Kinds\Expense::lineOfCreditSecured(), fn () => Kinds\Liability::lineOfCreditSecured()],
    [fn () => Kinds\Expense::mortgageInvestment(), fn () => Kinds\Liability::mortgageInvestment()],
    [fn () => Kinds\Expense::HECSHelp(), fn () => Kinds\Liability::HECSHelp()],
    [fn () => Kinds\Expense::outstandingTaxation(), fn () => Kinds\Liability::outstandingTaxation()],
    [fn () => Kinds\Expense::buyNowPayLater(), fn () => Kinds\Liability::buyNowPayLater()],
]);

it('does not create a liability for expenses that do not require one', function (
    Kinds\Expense $kind,
) {
    $application = Application::factory()
        ->commercialIndividual()
        ->create();

    $application->expenses()->delete();
    $application->liabilities()->delete();

    $application->expenses()->save(Expense::factory()->create([
        'kind_id' => (string) $kind,
    ]));

    $application = app(EnsureExpensesHaveLiabilities::class)->__invoke($application);

    expect($application->liabilities)->toHaveCount(0);
    expect($application->expenses->first()->liabilities)->toHaveCount(0);
})->with([
    [fn () => Kinds\Expense::boarder()],
    [fn () => Kinds\Expense::employerProvided()],
    [fn () => Kinds\Expense::livingWithParents()],
    [fn () => Kinds\Expense::renterAgent()],
    [fn () => Kinds\Expense::renterPrivate()],
    [fn () => Kinds\Expense::livingExpenses()],
]);

it('does not create empty liability if a null kind expense', function () {
    $application = Application::factory()
        ->commercialIndividual()
        ->create();

    $application->expenses()->delete();
    $application->liabilities()->delete();

    $application->expenses()->save(Expense::factory()->create([
        'kind_id' => null,
    ]));

    $application = app(EnsureExpensesHaveLiabilities::class)->__invoke($application);

    expect($application->liabilities)->toHaveCount(0);
    expect($application->expenses->first()->liabilities)->toHaveCount(0);
});

it('does not create a liability for an expense that already has one', function () {
    $application = Application::factory()
        ->commercialIndividual()
        ->create();

    $application->expenses()->delete();
    $application->liabilities()->delete();

    $liability = Liability::factory([
        'kind_id' => (string) Kinds\Liability::carLoan(),
    ])->create();

    $expense = Expense::factory([
        'kind_id' => (string) Kinds\Expense::carLoan(),
    ])->create();

    FinancialObject::empty()
        ->addLiability(
            liability: $liability,
            attachedExpense: $expense,
        )
        ->attachApplication($application)
        ->attachParty($application->people->first());

    $application->refresh();

    expect($application->liabilities)->toHaveCount(1);
    expect($application->expenses)->toHaveCount(1);

    $application = app(EnsureExpensesHaveLiabilities::class)->__invoke($application);

    expect($application->liabilities)
        ->toHaveCount(1)
        ->first()->id->toBe($liability->id)
        ->first()->kind_id->toBe((string) Kinds\Liability::carLoan());

    expect($application->expenses)
        ->toHaveCount(1)
        ->first()->id->toBe($expense->id)
        ->first()->kind_id->toBe((string) Kinds\Expense::carLoan());
});

it('does not create a liability for a financial object that already has multiple', function () {
    $application = Application::factory()
        ->commercialIndividual()
        ->create();

    $application->expenses()->delete();
    $application->liabilities()->delete();

    $liability = Liability::factory([
        'kind_id' => (string) Kinds\Liability::carLoan(),
    ])->create();

    $expense = Expense::factory([
        'kind_id' => (string) Kinds\Expense::carLoan(),
    ])->create();

    $asset = Asset::factory()
        ->investmentPropertyWithFinancials($application)
        ->create()
        ->refresh();

    $application->refresh();

    expect($asset->liabilities)->toHaveCount(2);
    expect($asset->liabilities->flatMap->expenses)->toHaveCount(2);

    $application = app(EnsureExpensesHaveLiabilities::class)->__invoke($application);

    expect($asset->liabilities)->toHaveCount(2);
    expect($asset->liabilities->flatMap->expenses)->toHaveCount(2);

    expect($application->liabilities)
        ->toHaveCount(2)
        ->first()->kind_id->toBe((string) Kinds\Liability::mortgageInvestment())
        ->last()->kind_id->toBe((string) Kinds\Liability::lineOfCreditSecured());

    expect($application->expenses)
        ->toHaveCount(2)
        ->first()->kind_id->toBe((string) Kinds\Expense::mortgageInvestment())
        ->last()->kind_id->toBe((string) Kinds\Expense::lineOfCreditSecured());
});

it('does not effect existing liabilities', function () {
    $application = Application::factory()
        ->commercialIndividual()
        ->create();

    $asset = Asset::factory()
        ->investmentPropertyWithFinancials($application)
        ->create()
        ->refresh();

    $application->refresh()->expenses()->save($expense = Expense::factory()->create([
        'kind_id' => (string) Kinds\Expense::carLoan(),
    ]));

    $liability1 = $asset->liabilities->first();
    $liability2 = $asset->liabilities->last();

    $application = app(EnsureExpensesHaveLiabilities::class)->__invoke($application);

    $liability3 = $expense->refresh()->liabilities->first();

    expect($application->liabilities)
        ->toHaveCount(3)
        ->map->kind_id->toArray()->toEqual([
            (string) Kinds\Liability::mortgageInvestment(),
            (string) Kinds\Liability::lineOfCreditSecured(),
            (string) Kinds\Liability::carLoan(),
        ])
        ->map->id->toArray()->toEqual([
            $liability1->id,
            $liability2->id,
            $liability3->id,
        ]);
});
