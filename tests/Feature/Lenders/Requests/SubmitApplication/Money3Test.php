<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Expense;
use App\Lenders\Integrations\Money3\Enum\ExpenseType;
use App\Lenders\Integrations\Money3\Requests\SubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Expense as ApplicationExpense;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\Frequency;
use Database\Seeders\Tests\Applications\Consumer\Money3Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksSnowflakes::class,
)->group('Lenders', 'SubmitApplication', 'SubmitApplicationRequests');

beforeEach(function () {
    $this->travelTo('2022-11-01');

    $this->seed(Money3Seeder::class);

    Storage::fake();
});

afterEach(fn () => $this->travelBack());

it('builds request from application asset', function () {
    $application = Application::firstWhere('guid', Money3Seeder::APPLICATION_SECURED_MONEY_3);

    money3ApplicationRequestFromApplication($application);
});

function money3ApplicationRequestFromApplication(Application $application)
{
    $request = new SubmitApplicationRequest($application->lenderSubmission);

    $data = Arr::except(
        $request->body()->all(),
        [
            'brokerLoanReferenceId',
            'applicants.0.id',
            'applicants.1.id',
            'applicants.0.employments.0.id',
            'applicants.0.employments.1.id',
            'applicants.0.employments.2.id',
            'applicants.1.employments.0.id',
            'expenses.0.id', 'expenses.0.owners',
            'expenses.1.id', 'expenses.1.owners',
            'expenses.2.id', 'expenses.2.owners',
            'expenses.3.id', 'expenses.3.owners',
            'expenses.4.id', 'expenses.4.owners',
            'expenses.5.id', 'expenses.5.owners',
            'expenses.6.id', 'expenses.6.owners',
            'expenses.7.id', 'expenses.7.owners',
            'expenses.8.id', 'expenses.8.owners',
            'expenses.9.id', 'expenses.9.owners',
            'expenses.10.id', 'expenses.10.owners',
            'incomes.0.employmentId', 'incomes.0.owners',
            'incomes.1.employmentId', 'incomes.1.owners',
            'incomes.2.employmentId', 'incomes.2.owners',
            'incomes.3.employmentId', 'incomes.3.owners',
            'residentialAssets.0.owners',
        ]
    );

    expect($data)->toMatchSnapshot();
}

it('correctly sets expense type', function () {
    $application = Application::firstWhere('guid', Money3Seeder::APPLICATION_SECURED_MONEY_3);
    $application->expenses->first->isLivingExpense()->livingExpenses()->delete();
    $application->expenses()->delete();

    $application->primaryApplicant()->expenses()->save(
        $expense = ApplicationExpense::factory()->create([
            'kind_id' => (string) ExpenseKind::buyNowPayLater(),
            'payment_amount' => 2412,
            'payment_frequency' => (string) Frequency::monthly(),
        ])
    );
    $application->expenses()->save($expense);

    $expense = Expense::fromModel($expense);

    expect(($expenseTypeEnum = $expense->expenseType)->value)
        ->toBe('Other Expenses')
        ->and($expenseTypeEnum)->toBeInstanceOf(ExpenseType::class);
});
