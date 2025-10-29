<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetServicingDetailsController;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application as Models;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetServicingDetailsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Models\Application::factory()->owned()->withPrimaryIndividualApplicant()->create();

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('prevents access if the user does not have permission to the provided application', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => User::factory()->active()->create()->id,
        ]);

        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertForbidden();
    });

    it('displays servicing details correctly', function () {
        $application = Application::factory()->withPrimaryIndividualApplicant()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);
        $person = $application->primaryApplicant();

        $currentIncome = $application->incomes()->save(
            Income::factory()->currentPaygEmployment()->create([
                'net_monthly_amount' => 540,
                'benefit_amount' => null,
                'net_income' => null,
                'overtime_pay_monthly_net' => null,
                'bonus_monthly_net' => null,
                'commission_monthly_net' => null,
                'work_allowance_net_monthly' => null,
                'investment_income' => null,
                'revenue' => null,
                'net_standard_pay' => null,
                'gross_annual_income' => null,
                'depreciation' => null,
                'profit_before_tax_annual' => null,
            ])
        );
        $currentIncome->people()->attach($person);
        $currentIncome->save();

        $secondaryIncome = $application->incomes()->save(
            Income::factory()->make([
                'kind_id' => IncomeKind::agePension()->value,
                'income_situation' => IncomeSituation::current()->value,
                'employment_job_status' => 'Other Income',
                'net_monthly_amount' => 43.33,
                'income_period' => 'Monthly',
                'benefit_amount' => 43.33,
                'net_monthly_amount' => null,
                'net_income' => null,
                'overtime_pay_monthly_net' => null,
                'bonus_monthly_net' => null,
                'commission_monthly_net' => null,
                'work_allowance_net_monthly' => null,
                'investment_income' => null,
                'revenue' => null,
                'net_standard_pay' => null,
                'gross_annual_income' => null,
                'depreciation' => null,
                'profit_before_tax_annual' => null,
            ])
        );
        $secondaryIncome->people()->attach($person);
        $secondaryIncome->save();

        $expense = $application->expenses()->save(
            Expense::factory()->livingExpenses()->create()
        );

        $expense->people()->attach($person);
        $expense->save();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->surplus->value->toBe('-416.67')
                    ->commitment->value->toBe('29000.00')
                    ->totalMonthlyIncome->value->toBe('583.33')
                    ->incomes->toHaveCount(1)
                    ->incomes->{0}->name->not->toBeEmpty()
                    ->incomes->{0}->totalPrimaryIncome->value->toBe('540.00')
                    ->incomes->{0}->totalSecondaryIncome->value->toBe('43.33')
                    ->incomes->{0}->totalIncome->value->toBe('583.33')
                    ->totalExpenses->totalMonthlyExpense->value->toBe('1000.00');
            });
    });

    it('displays servicing details of commercial application', function () {
        $application = Application::factory()->commercialEntity()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->surplus->value->toBe('0.00')
                    ->commitment->value->toBe('29000.00')
                    ->incomes->toHaveCount(3)
                    ->totalMonthlyIncome->value->toBe('0.00')
                    ->totalExpenses->totalMonthlyExpense->value->toBe('0.00');
            });
    });

    it('filters out is to be paid out expenses', function () {
        $application = Application::factory()->withPrimaryIndividualApplicant()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);
        $primary = $application->primaryApplicant();

        $creditCard = Liability::factory()
            ->creditCard()
            ->create([
                'to_be_paid_out' => YesNo::No,
            ]);

        FinancialObject::from($creditCard)
            ->addExpense($expense1 = Expense::factory()->creditCard()->create([
                'payment_frequency' => (string) Frequency::monthly(),
            ]), $creditCard)
            ->attachApplication($application);
        $expense1->people()->attach($primary);

        $creditCardToBePaidOut = Liability::factory()
            ->creditCard()
            ->create([
                'to_be_paid_out' => YesNo::Yes,
            ]);

        FinancialObject::from($creditCardToBePaidOut)
            ->addExpense($expense2 = Expense::factory()->creditCard()->create([
                'payment_frequency' => (string) Frequency::monthly(),
            ]), $creditCardToBePaidOut)
            ->attachApplication($application);
        $expense2->people()->attach($primary);

        $personalLoan = Liability::factory()
            ->unsecuredPersonalLoan()
            ->create([
                'to_be_paid_out' => null,
            ]);

        FinancialObject::from($personalLoan)
            ->addExpense($expense3 = Expense::factory()->unsecuredPersonalLoan()->create([
                'payment_frequency' => (string) Frequency::monthly(),
            ]), $personalLoan)
            ->attachApplication($application);
        $expense3->people()->attach($primary);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.servicing-details', [
            'application' => $application->guid,
        ]))->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->totalExpenses->unsecuredLoans->value->toBe('900.00')
                    ->totalExpenses->cardsAndCredit->value->toBe('2000.00')
                    ->totalExpenses->totalMonthlyExpense->value->toBe('2900.00');
            });
    });
});
