<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\BankStatements\Http\Controllers\GetBankStatementInsightsController;
use App\Models\Application\Application;
use App\Models\Application\BankStatementCallback;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('BankStatements');

describe(GetBankStatementInsightsController::class, function () {
    it('returns a list of insights newest first', function () {
        $actor = $this->resolveActor('user');

        $application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => $actor->id,
            ]);

        Passport::actingAs($actor);

        $person1 = $application
            ->people
            ->first();

        $person2 = Person::factory()
            ->director()
            ->create([
                'first_name' => 'Director',
                'middle_name' => null,
                'last_name' => 'Two',
                'mobile_phone' => '0400000002',
                'email' => 'director.two@business.dev',
            ]);

        $business = $application
            ->businesses
            ->first();

        AddApplicationPart::make($application)
            ->add($person2)
            ->as(Kinds\Part::director())
            ->to($business)
            ->save();

        $bankStatement1 = BankStatementRequest::factory()
            ->sentTo($person1)
            ->forApplication($application)
            ->create([
                'expires_at' => Date::now()->addDays(7),
                'created_at' => '2000-06-12',
            ]);

        $bankStatement1->forPeriod(StatementPeriod::NinetyDays)->withBusinessSubject($business);

        $bankStatement2 = BankStatementRequest::sendToIndividualOnApplication($person2, $application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$person1]));

        $bankStatement1->callbacks()->save(BankStatementCallback::factory()
            ->withRawData()
            ->create()
        );

        $bankStatement2->callbacks()->save(BankStatementCallback::factory()
            ->withRawData()
            ->create()
        );

        getJson(route('api.v2.applications.enablement.bank-statements.insights', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('0', fn (AssertableJson $json) => $json
                    ->where('title', $bankStatement2->title)
                    ->where('wagesMonthly.value', '0.00')
                    ->where('centrelinkMonthly.value', '0.00')
                    ->where('rentDebitsExcludingStrata.value', '0.00')
                    ->where('rentCreditsSimpleAverage.value', '0.00')
                    ->where('dishonoursMonthly.value', '0.00')
                    ->where('overdrawnMonthly.value', '0.00')
                    ->where('daysInNegative', 114)
                    ->where('monthlyDiscretionarySpendingTotal.value', '1289.87')
                    ->where('monthlyExpensesSummaryLiving.value', '1227.30')
                    ->where('totalLivingExpensesMonthly.value', '2740.91')
                    ->where('saccLoansCountBy30DayPeriods', [
                        ['key' => 'Month 1', 'value' => 2],
                        ['key' => 'Month 2', 'value' => 1],
                        ['key' => 'Month 3', 'value' => 2],
                    ])
                    ->where('numberOfNonSACCLoans', 18)
                    ->where('numberOfBNPLProviders', 0)
                    ->where('centrelinkIrregularPaymentsMonthly.value', '567.77')
                    ->where('gamblingPercentageOfIncome', 0)
                    ->where('countOfATMWithdrawals', 0)
                    ->where('centrelinkAsAPercentageOfTotalIncome', 76.45)
                    ->where('numberOfDishonours', 0)
                    ->where('gamblingExpenditureMonthly.value', '270.95')
                    ->where('creditCardRepaymentsMonthly.value', '0.00')
                    ->where('debtCollectionConsolidationAndManagementMonthly.value', '0.00')
                )
                ->has('1', fn (AssertableJson $json) => $json
                    ->where('title', $bankStatement1->title)
                    ->where('wagesMonthly.value', '0.00')
                    ->where('centrelinkMonthly.value', '0.00')
                    ->where('rentDebitsExcludingStrata.value', '0.00')
                    ->where('rentCreditsSimpleAverage.value', '0.00')
                    ->where('dishonoursMonthly.value', '0.00')
                    ->where('overdrawnMonthly.value', '0.00')
                    ->where('daysInNegative', 114)
                    ->where('monthlyDiscretionarySpendingTotal.value', '1289.87')
                    ->where('monthlyExpensesSummaryLiving.value', '1227.30')
                    ->where('totalLivingExpensesMonthly.value', '2740.91')
                    ->where('saccLoansCountBy30DayPeriods', [
                        ['key' => 'Month 1', 'value' => 2],
                        ['key' => 'Month 2', 'value' => 1],
                        ['key' => 'Month 3', 'value' => 2],
                    ])
                    ->where('numberOfNonSACCLoans', 18)
                    ->where('numberOfBNPLProviders', 0)
                    ->where('centrelinkIrregularPaymentsMonthly.value', '567.77')
                    ->where('gamblingPercentageOfIncome', 0)
                    ->where('countOfATMWithdrawals', 0)
                    ->where('centrelinkAsAPercentageOfTotalIncome', 76.45)
                    ->where('numberOfDishonours', 0)
                    ->where('gamblingExpenditureMonthly.value', '270.95')
                    ->where('creditCardRepaymentsMonthly.value', '0.00')
                    ->where('debtCollectionConsolidationAndManagementMonthly.value', '0.00')
                )
            );
    });
});
