<?php

declare(strict_types=1);

use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Applicant;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Debt;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\Expenses;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\SocietyOne\Enum\DebtRepaymentFrequency;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\DebtType;
use App\Lenders\Integrations\SocietyOne\Requests\SubmitApplicationQuoteRequest;
use App\Lenders\Integrations\SocietyOne\Requests\SubmitApplicationRequest as SocietyOneSubmitApplicationRequest;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\LivingExpense;
use App\Nodifi\Enum\Values\Frequency;
use Database\Seeders\Tests\Applications\Consumer\SocietyOneSeeder;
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

    $this->seed(SocietyOneSeeder::class);

    Storage::fake();
});

it('builds request from application unsecured', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal no business', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
    $application->businesses()->delete();

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal no primary business', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
    $application->lenderSubmission->application->primaryBusiness()->delete();

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal no liabilities', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);
    $application->liabilities()->delete();

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal no previous address', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

    $application
        ->getPrimaryPerson()
        ->occupancies()
        ->where('occupancy_situation', '<>', 'Current')
        ->delete();

    societyOneApplicationRequestFromApplication($application);
    societyOneApplicationQuoteRequestFromApplication($application);
});

it('builds request from application personal with to be paid out liabilities', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

    expect(($primary = $application->primaryApplicant())->liabilities)->toHaveCount(3);
    expect($primary->liabilities->filter->isToBePaidOut())->toHaveCount(1);
    expect($primary->liabilities->reject->isToBePaidOut())->toHaveCount(2);

    $liability1 = $primary->liabilities()->save(
        Liability::factory()->creditCard()->create([
            'amount_owing' => '1000',
            'to_be_paid_out' => 'No',
        ])
    );
    $expense1 = $primary->expenses()->save(
        Expense::factory()->creditCard()->create()
    );
    $liability1->expenses()->save($expense1);
    $application->liabilities()->save($liability1);
    $application->expenses()->save($expense1);

    tap($primary->refresh(), function ($person) {
        expect($person->liabilities)->toHaveCount(4);
        expect($person->liabilities->filter->isToBePaidOut())->toHaveCount(1);
        expect($person->liabilities->reject->isToBePaidOut())->toHaveCount(3);

        $data = SubmitApplication::fromModel($person->application, 'test-quote-id')->toArray();

        expect($data['debts'])->toHaveCount(4);
    });
});

it('builds request from application personal without drivers license', function (): void {
    $application = Application::firstWhere('guid', SocietyOneSeeder::APPLICATION_UNSECURED_SOCIETY_ONE);

    $application->primaryApplicant()->update([
        'drivers_licence_number' => null,
    ]);

    $data = Applicant::fromModel($application)->toArray();

    expect($data)->driverLicenseNumber->toBeNull();
});

function societyOneApplicationRequestFromApplication(Application $application)
{
    $request = new SocietyOneSubmitApplicationRequest(
        $application->lenderSubmission,
        'test-quote-id'
    );

    expect($request->body()->all())->toMatchSnapshot();
}

function societyOneApplicationQuoteRequestFromApplication(Application $application)
{
    $request = new SubmitApplicationQuoteRequest(
        $application->lenderSubmission
    );

    expect($request->body()->all())->toMatchSnapshot();
}

it('calculates expenses correctly if application is NBS', function (): void {
    $application = Application::factory()->consumerIndividualNbs()->create();
    $person = $application->primaryApplicant();

    $livingExpense = $application->expenses()->save(
        tap(Expense::factory()->livingExpenses()->create(), fn (Expense $expense) => $expense->livingExpenses()->saveMany([
            LivingExpense::factory()->groceriesFoodAndAlcohol()->make(['amount' => 200]),
            LivingExpense::factory()->motorVehicleMaintenance()->make(),
            LivingExpense::factory()->electricity()->make(['amount' => 50]),
            LivingExpense::factory()->recreationAndEntertainment()->make(),
            LivingExpense::factory()->phoneAndInternet()->make(),
            LivingExpense::factory()->earlyChildhoodEducation()->make(),
            LivingExpense::factory()->familyMaintenance()->make(),
            LivingExpense::factory()->homeAndContentsInsurance()->make(),
            LivingExpense::factory()->publicSchooling()->make(),
            LivingExpense::factory()->otherGeneralLiving()->make(),
        ]))
    );
    $livingExpense->people()->attach($person);
    $livingExpense->save();

    $rentalExpense = $application->expenses()->save(
        Expense::factory()->renterAgent()->create()
    );
    $rentalExpense->people()->attach($person);
    $rentalExpense->save();

    expect(Expenses::fromModel($application))
        ->toBeInstanceOf(Expenses::class)
        ->livingExpenses->toDecimal()->toBe('525.00')
        ->rentAmount->toDecimal()->toBe('866.66')
        ->rentFrequency->toBe(Frequency::monthly());
});

it('calculates debts correctly', function (): void {
    $application = Application::factory()->consumerIndividualNbs()->create();
    $person = $application->primaryApplicant();

    $income = $application->incomes()->save(
        Income::factory()->consumerIndividual()->create()
    );
    $income->people()->attach($person);
    $income->save();

    $income1 = $application->incomes()->save(
        Income::factory()->consumerIndividual()->create()
    );
    $income1->people()->attach($application->people->filter->isNonBorrower());
    $income1->save();

    $liability = $application->liabilities()->save(
        Liability::factory()->unsecuredPersonalLoan()->create([
            'amount_owing' => 22000,
            'to_be_paid_out' => 'No',
        ])
    );
    $liability->people()->attach($person);
    $liability->save();

    $expense1 = $application->expenses()->save(
        Expense::factory()->unsecuredPersonalLoan()->create([
            'payment_frequency' => (string) Frequency::weekly(),
            'payment_amount' => 150,
        ])
    );

    $expense1->people()->attach($person);
    $expense1->liabilities()->attach($liability);
    $expense1->save();

    $liability2 = $application->liabilities()->save(
        Liability::factory()->unsecuredPersonalLoan()->create([
            'amount_owing' => 200,
            'to_be_paid_out' => 'Yes',
        ])
    );
    $liability2->people()->attach($person);
    $liability2->save();

    $expense2 = $application->expenses()->save(
        Expense::factory()->unsecuredPersonalLoan()->create([
            'payment_frequency' => (string) Frequency::weekly(),
            'payment_amount' => 150,
        ])
    );

    $expense2->people()->attach($person);
    $expense2->liabilities()->attach($liability2);
    $expense2->save();

    expect(($dto = SubmitApplication::fromModel($application, 'test-quote-id'))->debts[0])
        ->toBeInstanceOf(Debt::class)
        ->amountOwing->toDecimal()->toBe('22000.00')
        ->repaymentAmount->toDecimal()->toBe('150.00')
        ->repaymentFrequency->toBe(DebtRepaymentFrequency::weekly())
        ->type->toBe(DebtType::personalLoanCarLoan())
        ->and($dto->debts)->toHaveCount(2);
});

it('identifies debts consolidating correctly', function (): void {
    $application = Application::factory()->consumerIndividualNbs()->create();
    $person = $application->primaryApplicant();

    $income = $application->incomes()->save(
        Income::factory()->consumerIndividual()->create()
    );
    $income->people()->attach($person);
    $income->save();

    $income1 = $application->incomes()->save(
        Income::factory()->consumerIndividual()->create()
    );
    $income1->people()->attach($application->people->filter->isNonBorrower());
    $income1->save();

    $liability = $application->liabilities()->save(
        Liability::factory()->unsecuredPersonalLoan()->create([
            'amount_owing' => 22000,
            'to_be_paid_out' => 'No',
        ])
    );
    $liability->people()->attach($person);
    $liability->save();

    $expense1 = $application->expenses()->save(
        Expense::factory()->unsecuredPersonalLoan()->create([
            'payment_frequency' => (string) Frequency::weekly(),
            'payment_amount' => 150,
        ])
    );

    $expense1->people()->attach($person);
    $expense1->liabilities()->attach($liability);
    $expense1->save();

    $liability2 = $application->liabilities()->save(
        Liability::factory()->unsecuredPersonalLoan()->create([
            'amount_owing' => 200,
            'to_be_paid_out' => 'Yes',
        ])
    );
    $liability2->people()->attach($person);
    $liability2->save();

    $expense2 = $application->expenses()->save(
        Expense::factory()->unsecuredPersonalLoan()->create([
            'payment_frequency' => (string) Frequency::weekly(),
            'payment_amount' => 150,
        ])
    );

    $expense2->people()->attach($person);
    $expense2->liabilities()->attach($liability2);
    $expense2->save();

    expect(($dto = SubmitApplication::fromModel($application, 'test-quote-id'))->debts[0])
        ->consolidate->toBeFalse()
        ->and($dto->debts[1])->consolidate->toBeTrue()
        ->and($dto->debts)->toHaveCount(2);
});
