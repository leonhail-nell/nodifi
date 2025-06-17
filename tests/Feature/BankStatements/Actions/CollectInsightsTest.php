<?php

declare(strict_types=1);

use App\BankStatements\Actions\CollectInsights;
use App\BankStatements\Data\Responses\InsightsData;
use App\BankStatements\Enums\StatementPeriod;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('generates insights for a person', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $person = $application
        ->people
        ->first();

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $bankStatement->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    expect(app(CollectInsights::class)->forPerson($person))
        ->toHaveCount(1)
        ->toContainOnlyInstancesOf(InsightsData::class);
});

it('generates insights for an application', function () {
    $application = Application::factory()
        ->consumerNonBorrowingSpouse()
        ->create();

    $person1 = $application
        ->people
        ->first();

    $person2 = $application
        ->people
        ->last();

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]));

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person2, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person2]));

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    expect(app(CollectInsights::class)->forApplication($application))
        ->toHaveCount(2)
        ->toContainOnlyInstancesOf(InsightsData::class);
});

it('generates insights for a business application', function () {
    $application = Application::factory()
        ->commercialEntity()
        ->create();

    $person = $application
        ->people
        ->first();

    $business = $application
        ->businesses
        ->first();

    $bankStatement1 = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withBusinessSubject($business);

    $bankStatement1->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    $bankStatement2->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    expect(app(CollectInsights::class)->forApplication($application))
        ->toHaveCount(2)
        ->toContainOnlyInstancesOf(InsightsData::class);
});

it('maps the decision metrics to 180 day insights', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $person = $application
        ->people
        ->first();

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $bankStatement->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/bank-of-statements-180-days')
        ->create()
    );

    expect(app(CollectInsights::class)->forPerson($person)->first())
        ->wagesMonthly->toFloat()->toBe(0.0)
        ->centrelinkMonthly->toFloat()->toBe(0.0)
        ->rentDebitsExcludingStrata->toFloat()->toBe(0.0)
        ->rentCreditsSimpleAverage->toFloat()->toBe(0.0)
        ->dishonoursMonthly->toFloat()->toBe(0.0)
        ->overdrawnMonthly->toFloat()->toBe(0.0)
        ->daysInNegative->toBe(188)
        ->monthlyDiscretionarySpendingTotal->toFloat()->toBe(2624.40)
        ->monthlyExpensesSummaryLiving->toFloat()->toBe(1325.58)
        ->totalLivingExpensesMonthly->toFloat()->toBe(3688.58)
        ->numberOfNonSACCLoans->toBe(33)
        ->numberOfBNPLProviders->toBe(0)
        ->centrelinkIrregularPaymentsMonthly->toFloat()->toBe(680.54)
        ->gamblingPercentageOfIncome->toFloat()->toBe(0.0)
        ->countOfATMWithdrawals->toBe(0)
        ->centrelinkAsAPercentageOfTotalIncome->toFloat()->toBe(47.39)
        ->numberOfDishonours->toBe(0)
        ->gamblingExpenditureMonthly->toFloat()->toBe(832.88)
        ->creditCardRepaymentsMonthly->toFloat()->toBe(0.0)
        ->debtCollectionConsolidationAndManagementMonthly->toFloat()->toBe(0.0);
});

it('maps the decision metrics to 90 day insights', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $person = $application
        ->people
        ->first();

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $bankStatement->callbacks()->save(BankStatementCallback::factory()
        ->withRawData('bank-statements/bank-of-statements-90-days')
        ->create()
    );

    expect(app(CollectInsights::class)->forPerson($person)->first())
        ->wagesMonthly->toFloat()->toBe(388.09)
        ->centrelinkMonthly->toFloat()->toBe(372.74)
        ->rentDebitsExcludingStrata->toFloat()->toBe(778.49)
        ->rentCreditsSimpleAverage->toFloat()->toBe(0.0)
        ->dishonoursMonthly->toFloat()->toBe(0.0)
        ->overdrawnMonthly->toFloat()->toBe(357.16)
        ->daysInNegative->toBe(154)
        ->monthlyDiscretionarySpendingTotal->toFloat()->toBe(1603.44)
        ->monthlyExpensesSummaryLiving->toFloat()->toBe(2251.55)
        ->totalLivingExpensesMonthly->toFloat()->toBe(4130.47)
        ->numberOfNonSACCLoans->toBe(18)
        ->numberOfBNPLProviders->toBe(0)
        ->centrelinkIrregularPaymentsMonthly->toFloat()->toBe(372.74)
        ->gamblingPercentageOfIncome->toFloat()->toBe(0.0)
        ->countOfATMWithdrawals->toBe(0)
        ->centrelinkAsAPercentageOfTotalIncome->toFloat()->toBe(48.99)
        ->numberOfDishonours->toBe(0)
        ->gamblingExpenditureMonthly->toFloat()->toBe(266.47)
        ->creditCardRepaymentsMonthly->toFloat()->toBe(0.0)
        ->debtCollectionConsolidationAndManagementMonthly->toFloat()->toBe(0.0);
});

it('genereates a readable title for the insights data', function () {
    Date::setTestNow('2027-06-24 23:11:54');

    $application = Application::factory()
        ->commercialEntity()
        ->create();

    $business = $application->businesses->first();
    $business->update([
        'business_legal_name' => 'My Business',
    ]);

    $person1 = $application->people()->save(Person::factory()->create([
        'first_name' => 'One',
        'middle_name' => 'Two',
        'last_name' => 'Three',
    ]));

    $person2 = $application->people()->save(Person::factory()->create([
        'first_name' => 'Four',
        'middle_name' => 'Five',
        'last_name' => 'Six',
    ]));

    $bankStatement = BankStatementRequest::sendToIndividualOnApplication($person1, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person1, $person2]))
        ->withBusinessSubject($business);

    $bankStatement->callbacks()->save(BankStatementCallback::factory()
        ->withRawData()
        ->create()
    );

    expect(app(CollectInsights::class)->forPerson($person1)->first())
        ->title->toBe('365 Days - 24/06/2027 - One Two Three, Four Five Six, My Business');
});
