<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Calculators\LoanCalculators\Controllers\UpdateLoanCalculatorController;
use App\Enums\Applications\ProductType;
use App\Models\Application as Models;
use App\Models\Application\Calculator;
use App\Models\Application\Group;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;

use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)->group('Calculators', 'LoanCalculators');

beforeEach(function () {
    $this->input = [
        'name' => 'Test Amortisation',
        'type' => ProductType::ChattelMortgageSSA->value,
        'estimatedSettlementDate' => '2024-08-06',
        'purchaseAmountExGst' => '0.00',
        'isGstExempt' => false,
        'purchaseAmount' => '65000.00',
        'cashDeposit' => '0.00',
        'tradeInAmount' => '0.00',
        'payoutAmount' => '0.00',
        'isCarLoan' => true,
        'lctApplies' => false,
        'fuelEfficient' => true,
        'gstFreeAmount' => '0.00',
        'paymentTerms' => 'In Arrears',
        'loanReason' => 'A NEEEEEEW CARRRR!',
        'term' => '60',
        'paymentFrequency' => 'Monthly',
        'wholesaleRate' => '5.00',
        'balloon' => [
            'method' => '$',
            'amount' => '10000.00',
            'percentage' => '0.00',
        ],
        'upfrontFees' => '0.00',
        'financedFees' => '0.00',
        'monthlyFee' => '0.00',
        'brokerage' => [
            'method' => '$',
            'amount' => '2000.00',
            'percentage' => '0.00',
        ],
        'itcApplies' => false,
        'structuredPayments' => [
            [
                'period' => '1',
                'date' => '2024-09-06',
                'paymentAmount' => '2000.00',
                'plusRegularPayment' => false,
            ],
        ],
    ];
});

describe(UpdateLoanCalculatorController::class, function () {
    it('authorizes the endpoint', function () {
        $calculator = Calculator::factory()
            ->for(User::factory()->create())
            ->create();

        patchJson(
            uri: route('api.v2.loan-calculators.update', [
                'calculator' => $calculator,
            ]),
            data: $this->input
        )->assertUnauthorized();
    });

    it('disallows user updating a non-amortisation calculator', function () {
        Passport::actingAs($this->resolveActor('user'));

        $calculator = Calculator::factory()
            ->financialScorecard()
            ->for(User::factory()->create())
            ->create(['application_id' => null]);

        patchJson(
            uri: route('api.v2.loan-calculators.update', [
                'calculator' => $calculator->id,
            ]),
            data: $this->input
        )->assertForbidden();
    });

    it('updates loan calculator without application', function () {
        Passport::actingAs($user = $this->resolveActor('user'));

        $calculator = Calculator::factory([
            'input' => null,
            'type' => CalculatorType::AmortisationCalculator,
        ])
            ->for($user)
            ->create(['application_id' => null]);

        $this->input['structuredPayments'] = null;

        patchJson(
            uri: route('api.v2.loan-calculators.update', [
                'calculator' => $calculator->id,
            ]),
            data: $this->input
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $schedule = Models\AmortisationSchedule::where('calculator_id', $response->json('id'))->get();

                expect($schedule)->toHaveCount(60);

                expect($schedule->first())
                    ->payment_date->toDateString()->toBe('2024-09-06')
                    ->period->toBe(1)
                    ->principal->toBe(785.9)
                    ->interest->toBe(331.43)
                    ->remaining_principal->toBe(64_214.1)
                    ->running_balance->toBe(75_922.47)
                    ->amount->toBe(1_117.33)
                    ->additional_payment_amount->toBe(0.0)
                    ->additional_payment_includes_regular->toBeFalse();
            });
    });

    it('allows user updates a non owned loan calculator', function () {
        Passport::actingAs($this->resolveActor('group_app_manager'));

        $calculator = Calculator::factory([
            'input' => null,
            'type' => CalculatorType::AmortisationCalculator,
        ])
            ->for($this->resolveActor('user'))
            ->create(['application_id' => null]);

        $this->input['structuredPayments'] = null;

        patchJson(
            uri: route('api.v2.loan-calculators.update', [
                'calculator' => $calculator->id,
            ]),
            data: $this->input
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $schedule = Models\AmortisationSchedule::where('calculator_id', $response->json('id'))->get();

                expect($schedule)->toHaveCount(60);

                expect($schedule->first())
                    ->payment_date->toDateString()->toBe('2024-09-06')
                    ->period->toBe(1)
                    ->principal->toBe(785.9)
                    ->interest->toBe(331.43)
                    ->remaining_principal->toBe(64_214.1)
                    ->running_balance->toBe(75_922.47)
                    ->amount->toBe(1_117.33)
                    ->additional_payment_amount->toBe(0.0)
                    ->additional_payment_includes_regular->toBeFalse();
            });
    });

    it('prevents non-group users from updating a loan calculator', function () {
        $currentUser = $this->resolveActor('group_app_manager');
        $currentUser->groups()->delete();
        $currentUser->groups()->attach($group = Group::factory()->nodifi()->create());
        $currentUser->defaultGroup()->associate($group)->save();

        Passport::actingAs($currentUser);

        $calculator = Calculator::factory([
            'input' => null,
            'type' => CalculatorType::AmortisationCalculator,
        ])
            ->for($this->resolveActor('user'))
            ->create(['application_id' => null]);

        patchJson(
            uri: route('api.v2.loan-calculators.update', [
                'calculator' => $calculator->id,
            ]),
            data: $this->input
        )->assertForbidden();
    });

    it('updates loan calculator structured payment', function () {
        Passport::actingAs($this->resolveActor('group_app_manager'));

        $calculator = Calculator::factory([
            'input' => null,
            'type' => CalculatorType::AmortisationCalculator,
        ])
            ->for($this->resolveActor('user'))
            ->create(['application_id' => null]);

        $this->input['structuredPayments'] = [
            [
                'period' => '1',
                'date' => '2024-09-06',
                'paymentAmount' => '45000.00',
                'plusRegularPayment' => true,
            ],
        ];

        patchJson(
            uri: route('api.v2.loan-calculators.update', [
                'calculator' => $calculator->id,
            ]),
            data: $this->input
        )->assertOk()
            ->tap(function (TestResponse $response) {
                $schedule = Models\AmortisationSchedule::where('calculator_id', $response->json('id'))->get();

                expect($schedule->first())
                    ->payment_date->toDateString()->toBe('2024-09-06')
                    ->period->toBe(1)
                    ->principal->toBe(44853.11)
                    ->interest->toBe(418.54)
                    ->remaining_principal->toBe(20_146.89)
                    ->running_balance->toBe(26_027.35)
                    ->amount->toBe(45_271.65)
                    ->additional_payment_amount->toBe(45000.0)
                    ->additional_payment_includes_regular->toBeTrue();
            });
    });
});
