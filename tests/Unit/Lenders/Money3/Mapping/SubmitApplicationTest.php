<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\Money3\Enum\ExpenseType;
use App\Lenders\Integrations\Money3\Enum\Frequency;
use App\Lenders\Integrations\Money3\Enum\LoanType;
use App\Models\Application\Expense;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Expense as KindsExpense;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\LoanType as NodifiLoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\State;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('removes address if state outside australia', function () {
    $asset = $this->application->primaryApplicant()->assets->first->isOwnerOccupied();
    $asset->address->update([
        'state' => (string) State::outsideAustralia(),
    ]);

    expect(SubmitApplication::fromModel($this->application)->residentialAssets)->toBeEmpty();
});

it('correctly sets broker loan reference id', function () {
    $this->application->primaryApplicant()->update([
        'first_name' => 'Nezuko',
        'last_name' => 'Kamado',
    ]);

    $submitApp = SubmitApplication::fromModel($this->application)->toArray();

    expect($submitApp['brokerLoanReferenceId'])->toBe($this->application->id.'-'.$this->application->lenderSubmission->id);
});

it('correctly makes purpose', function () {
    $this->application->purchases->first()->update([
        'make' => 'Toyota',
        'model' => 'Hatchback',
        'year_of_manufacture' => '2023',
    ]);

    $submitApp = SubmitApplication::fromModel($this->application)->toArray();

    expect($submitApp['purpose'])->toBe('To purchase 2023, Toyota, Hatchback');
});

it('correctly sets loan type if other is not selected', function (callable $loanType, LoanType $expected) {
    $this->application->loan->update([
        'loan_type' => $loanType(),
        'personal_loan_reason' => PersonalLoanReason::homeImprovements()->value,
    ]);

    $this->application->purchases->first()->update([
        'kind' => PurchaseKind::motorVehicle()->value,
    ]);

    $submitApp = SubmitApplication::fromModel($this->application);

    expect($submitApp->loanType->equals($expected))->toBeTrue();
})->with([
    'Secured' => [
        fn () => NodifiLoanType::assetFinance()->value,
        LoanType::carPurchase(),
    ],
    'Unsecured' => [
        fn () => NodifiLoanType::unsecured()->value,
        LoanType::repairsRenovations(),
    ],
]);

it('correctly sets loan type if other is selected', function (callable $loanType, LoanType $expected) {
    $this->application->loan->update([
        'loan_type' => $loanType(),
        'lender' => [
            'money3' => [
                'loanType' => LoanType::emergencyExpenses(),
            ],
        ],
    ]);

    $submitApp = SubmitApplication::fromModel($this->application);

    expect($submitApp->loanType->equals($expected))->toBeTrue();
})->with([
    'Secured' => [
        fn () => NodifiLoanType::assetFinance()->value,
        LoanType::emergencyExpenses(),
    ],
    'Unsecured' => [
        fn () => NodifiLoanType::unsecured()->value,
        LoanType::emergencyExpenses(),
    ],
]);

it('omits security when purchase is other equipment', function () {
    $this->application->purchases->first()->forceFill([
        'kind_id' => (string) PurchaseKind::computerHardware(),
    ])->save();

    $submitApp = SubmitApplication::fromModel($this->application)->toArray();

    $this->assertArrayNotHasKey('security', $submitApp);
});

it('should return expenses even having living expenses only', function () {
    $this->application->expenses->first->isLivingExpenses()->livingExpenses()->delete();
    $this->application->expenses()->delete();

    $expense = $this->application->primaryApplicant()->expenses()->save(
        Expense::factory()->livingExpenses()->create()
    );
    $this->application->expenses()->save($expense);

    $submitApp = SubmitApplication::fromModel($this->application)->toArray();

    expect($submitApp['expenses'])->not->toBeEmpty();
});

it('exclude own outright expenses', function () {
    $this->application->expenses->first->isLivingExpenses()->livingExpenses()->delete();
    $this->application->expenses()->delete();

    $expense1 = $this->application->primaryApplicant()->expenses()->save(
        Expense::factory()->livingExpenses()->create()
    );
    $this->application->expenses()->save($expense1);

    $expense2 = $this->application->primaryApplicant()->expenses()->save(
        Expense::factory()->make([
            'kind_id' => (string) KindsExpense::ownOutright(),
            'payment_frequency' => 'Monthly',
            'payment_amount' => 2000,
        ])
    );
    $this->application->expenses()->save($expense2);

    $submitApp = SubmitApplication::fromModel($this->application)->toArray();

    expect($submitApp['expenses'])->not->toMatchArray([
        'amount' => 2000,
        'frequency' => 'Monthly',
    ]);
});

it('excludes policy purchase', function () {
    $this->application->purchases()->delete();

    $this->application->purchases()->save(
        Purchase::factory()->insurance()->create()
    );

    $this->application->purchases()->save(
        Purchase::factory()->motorVehicle()->make()
    );

    expect($dto = SubmitApplication::fromModel($this->application))
        ->loanType->toBe(LoanType::carPurchase())
        ->and($dto->security)
        ->make->toBe('TESLA')
        ->model->toBe('MODEL S')
        ->engineNumber->toBe('1029384756');
});

it('maps living expenses', function () {
    $dto = SubmitApplication::fromModel($this->application);

    expect($dto->expenses[0])
        ->amount->toFloat()->toBe(500.00)
        ->expenseType->toBe(ExpenseType::otherExpenses())
        ->frequency->toBe(Frequency::monthly())
        ->and($dto->expenses[1])
        ->amount->toFloat()->toBe(100.00)
        ->expenseType->toBe(ExpenseType::homeAndUtility())
        ->frequency->toBe(Frequency::monthly())
        ->and($dto->expenses[2])
        ->amount->toFloat()->toBe(100.00)
        ->expenseType->toBe(ExpenseType::insurance())
        ->frequency->toBe(Frequency::monthly())
        ->and($dto->expenses[3])
        ->amount->toFloat()->toBe(200.00)
        ->expenseType->toBe(ExpenseType::foodAndEntertainment())
        ->frequency->toBe(Frequency::monthly())
        ->and($dto->expenses[4])
        ->amount->toFloat()->toBe(100.00)
        ->expenseType->toBe(ExpenseType::childSpouseMaintenance())
        ->frequency->toBe(Frequency::monthly());
});

dataset('loanTypeProvider', function () {
    yield 'Secured' => [
        fn () => NodifiLoanType::assetFinance()->value,
        LoanType::carPurchase(),
    ];

    yield 'Unsecured' => [
        fn () => NodifiLoanType::unsecured()->value,
        LoanType::repairsRenovations(),
    ];
});

dataset('loanTypeOtherProvider', function () {
    yield 'Secured' => [
        fn () => NodifiLoanType::assetFinance()->value,
        LoanType::emergencyExpenses(),
    ];

    yield 'Unsecured' => [
        fn () => NodifiLoanType::unsecured()->value,
        LoanType::emergencyExpenses(),
    ];
});
