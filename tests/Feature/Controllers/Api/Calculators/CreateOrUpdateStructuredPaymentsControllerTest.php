<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Models\Application as Models;
use App\Models\Application\Calculator;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\putJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'AmortisationCalculator');

describe('Create structured payments calculator', function () {
    it('authorises creating a calculator for an application', function () {
        $application = Models\Application::factory()->owned()->create();

        putJson(route('api.v2.calculators.structured-payments.loan.create-or-update', $application), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => null,
        ])->assertUnauthorized();
    });

    it('authorises persisting a calculator for an application', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Models\Application::factory()->create();

        putJson(route('api.v2.calculators.structured-payments.loan.create-or-update', $application), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => null,
        ])->assertForbidden();
    });

    it('creates a calculator for an application', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);

        Queue::fake([
            CreateFoldersForApplication::class,
            SyncTRODataToNodifiCrm::class,
        ]);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        putJson(route('api.v2.calculators.structured-payments.loan.create-or-update', $application), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => [
                'name' => 'Loan Calculator',
                'type' => 'chattel-mortgage-ssa',
                'estimatedSettlementDate' => '2024-08-06',
                'purchaseAmountExGst' => '0.00',
                'isGstExempt' => false,
                'purchaseAmount' => '20000',
                'cashDeposit' => '2222222',
                'tradeInAmount' => '0.00',
                'payoutAmount' => '0.00',
                'financedPolicies' => '1000.00',
                'isCarLoan' => false,
                'lctApplies' => false,
                'fuelEfficient' => false,
                'gstFreeAmount' => '0.00',
                'paymentTerms' => 'In Arrears',
                'loanReason' => '',
                'term' => '60',
                'paymentFrequency' => 'Monthly',
                'wholesaleRate' => '6.00',
                'balloon' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'upfrontFees' => '0.00',
                'financedFees' => '0.00',
                'monthlyFee' => '0.00',
                'brokerage' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'itcApplies' => false,
                'structuredPayments' => [],
            ],
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => $response
                    ->assertJsonStructure(CalculatorData::structure())
                    ->assertJsonStructure([
                        'input' => AmortisationFormData::structure(),
                    ])
                    ->assertJson([
                        'type' => CalculatorType::AmortisationCalculator->value,
                        'input' => [
                            'financedPolicies' => '1000.00',
                        ],
                    ])
            );

        Event::assertDispatched(
            fn (ApplicationCalculatorWasCreated $event) => $event->calculator->application->is($application)
        );
    });

    it('syncs calculator data on creation', function () {
        Queue::fake([
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        putJson(route('api.v2.calculators.structured-payments.loan.create-or-update', $application), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => [
                'name' => 'Loan Calculator',
                'type' => 'chattel-mortgage-ssa',
                'estimatedSettlementDate' => '2024-08-06',
                'purchaseAmountExGst' => '0.00',
                'isGstExempt' => false,
                'purchaseAmount' => '20000',
                'cashDeposit' => '2222222',
                'tradeInAmount' => '0.00',
                'payoutAmount' => '0.00',
                'isCarLoan' => false,
                'lctApplies' => false,
                'fuelEfficient' => false,
                'gstFreeAmount' => '0.00',
                'paymentTerms' => 'In Arrears',
                'loanReason' => '',
                'term' => '60',
                'paymentFrequency' => 'Monthly',
                'wholesaleRate' => '6.00',
                'balloon' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'upfrontFees' => '0.00',
                'financedFees' => '0.00',
                'monthlyFee' => '0.00',
                'brokerage' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'itcApplies' => false,
                'structuredPayments' => [],
                'notes' => '',
            ],
        ])
            ->assertOk();

        Queue::assertPushed(SyncTRODataToNodifiCrm::class);
    });
});

describe('Update structured payments calculator', function () {
    it('updates a calculator for an application', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        $calculator = $application->calculators()->make([
            'type' => $type = CalculatorType::AmortisationCalculator,
            'input' => CalculatorInput::fromCalculatorInputRequest([
                'name' => 'Loan Calculator',
                'type' => 'chattel-mortgage-ssa',
                'estimatedSettlementDate' => '2024-08-06',
                'purchaseAmountExGst' => '1.00',
                'isGstExempt' => false,
                'purchaseAmount' => '123',
                'cashDeposit' => '123',
                'tradeInAmount' => '1.00',
                'payoutAmount' => '1.00',
                'financedPolicies' => '1.00',
                'isCarLoan' => false,
                'lctApplies' => false,
                'fuelEfficient' => false,
                'gstFreeAmount' => '1.00',
                'paymentTerms' => 'In Advance',
                'loanReason' => '',
                'term' => '60',
                'paymentFrequency' => 'Monthly',
                'wholesaleRate' => '6.00',
                'balloon' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'monthlyFee' => '0.00',
                'brokerage' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'itcApplies' => false,
                'structuredPayments' => [],
                'notes' => '',
            ], $type),
        ]);

        $updatedInput = [
            'name' => 'Loan Calculator v2',
            'type' => 'consumer-loan',
            'estimatedSettlementDate' => '2024-08-06',
            'purchaseAmountExGst' => '2.00',
            'isGstExempt' => false,
            'purchaseAmount' => '10000',
            'cashDeposit' => '666',
            'tradeInAmount' => '2.00',
            'payoutAmount' => '2.00',
            'financedPolicies' => '2.00',
            'isCarLoan' => false,
            'lctApplies' => false,
            'fuelEfficient' => false,
            'gstFreeAmount' => '2.00',
            'paymentTerms' => 'In Arrears',
            'loanReason' => 'Other',
            'term' => '24',
            'paymentFrequency' => 'Weekly',
            'wholesaleRate' => '2.00',
            'balloon' => [
                'method' => '%',
                'amount' => '0.00',
                'percentage' => '50.00',
            ],
            'monthlyFee' => '444.00',
            'brokerage' => [
                'method' => '%',
                'amount' => '0.00',
                'percentage' => '50.00',
            ],
            'itcApplies' => false,
            'structuredPayments' => [],
            'notes' => 'This is a note',
        ];

        $calculator->save();

        Queue::fake(SyncTRODataToNodifiCrm::class);

        putJson(route('api.v2.calculators.structured-payments.loan.create-or-update', $application), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => $updatedInput,
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => $response
                    ->assertJsonStructure(CalculatorData::structure())
                    ->assertJson([
                        'input' => $updatedInput,
                    ])
                    ->assertJson([
                        'type' => CalculatorType::AmortisationCalculator->value,
                    ])
            );

        Queue::assertPushed(SyncTRODataToNodifiCrm::class);
        Event::assertNotDispatched(
            fn (ApplicationCalculatorWasCreated $event) => $event->calculator->application->is($application)
        );
    });
});

describe('Update structured payments calculator by ID', function () {
    it('returns a 404 if an invalid id is passed through', function () {
        Queue::fake([
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        putJson(route('api.v2.calculators.structured-payments.calculator.create-or-update', [
            $application,
            'calculator' => 'weird-id',
        ]), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => [
                'name' => 'Loan Calculator',
                'type' => 'chattel-mortgage-ssa',
                'estimatedSettlementDate' => '2024-08-06',
                'purchaseAmountExGst' => '0.00',
                'isGstExempt' => false,
                'purchaseAmount' => '20000',
                'cashDeposit' => '2222222',
                'tradeInAmount' => '0.00',
                'payoutAmount' => '0.00',
                'isCarLoan' => false,
                'lctApplies' => false,
                'fuelEfficient' => false,
                'gstFreeAmount' => '0.00',
                'paymentTerms' => 'In Arrears',
                'loanReason' => '',
                'term' => '60',
                'paymentFrequency' => 'Monthly',
                'wholesaleRate' => '6.00',
                'balloon' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'upfrontFees' => '0.00',
                'financedFees' => '0.00',
                'monthlyFee' => '0.00',
                'brokerage' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'itcApplies' => false,
                'structuredPayments' => [],
            ],
        ])
            ->assertNotFound();

        Queue::assertNotPushed(SyncTRODataToNodifiCrm::class);
    });

    it('returns a 404 if an invalid calculator is passed through', function () {
        Queue::fake([
            SyncTRODataToNodifiCrm::class,
            CreateFoldersForApplication::class,
        ]);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        $calculator = $application->calculators()->save(
            Calculator::factory()->propertyDevelopmentFundingWorksheet()->create()
        );

        putJson(route('api.v2.calculators.structured-payments.calculator.create-or-update', [
            'application' => $application->guid,
            'calculator' => $calculator->id,
        ]), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => [
                'name' => 'Loan Calculator',
                'type' => 'chattel-mortgage-ssa',
                'estimatedSettlementDate' => '2024-08-06',
                'purchaseAmountExGst' => '0.00',
                'isGstExempt' => false,
                'purchaseAmount' => '20000',
                'cashDeposit' => '2222222',
                'tradeInAmount' => '0.00',
                'payoutAmount' => '0.00',
                'isCarLoan' => false,
                'lctApplies' => false,
                'fuelEfficient' => false,
                'gstFreeAmount' => '0.00',
                'paymentTerms' => 'In Arrears',
                'loanReason' => '',
                'term' => '60',
                'paymentFrequency' => 'Monthly',
                'wholesaleRate' => '6.00',
                'balloon' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'upfrontFees' => '0.00',
                'financedFees' => '0.00',
                'monthlyFee' => '0.00',
                'brokerage' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'itcApplies' => false,
                'structuredPayments' => [],
            ],
        ])
            ->assertNotFound();

        Queue::assertNotPushed(SyncTRODataToNodifiCrm::class);
    });

    it('updates a calculator by ID for an application', function () {
        Event::fake(ApplicationCalculatorWasCreated::class);

        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Models\Application::factory()->for($user, 'owner')->create();

        $calculator = $application->calculators()->make([
            'type' => $type = CalculatorType::AmortisationCalculator,
            'input' => CalculatorInput::fromCalculatorInputRequest([
                'name' => 'Loan Calculator',
                'type' => 'chattel-mortgage-ssa',
                'estimatedSettlementDate' => '2024-08-06',
                'purchaseAmountExGst' => '1.00',
                'isGstExempt' => false,
                'purchaseAmount' => '123',
                'cashDeposit' => '123',
                'tradeInAmount' => '1.00',
                'payoutAmount' => '1.00',
                'financedPolicies' => '1.00',
                'isCarLoan' => false,
                'lctApplies' => false,
                'fuelEfficient' => false,
                'gstFreeAmount' => '1.00',
                'paymentTerms' => 'In Advance',
                'loanReason' => '',
                'term' => '60',
                'paymentFrequency' => 'Monthly',
                'wholesaleRate' => '6.00',
                'balloon' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'monthlyFee' => '0.00',
                'brokerage' => [
                    'method' => '$',
                    'amount' => '0.00',
                    'percentage' => '0.00',
                ],
                'itcApplies' => false,
                'structuredPayments' => [],
            ], $type),
        ]);

        $updatedInput = [
            'name' => 'Loan Calculator v2',
            'type' => 'consumer-loan',
            'estimatedSettlementDate' => '2024-08-06',
            'purchaseAmountExGst' => '2.00',
            'isGstExempt' => false,
            'purchaseAmount' => '10000',
            'cashDeposit' => '666',
            'tradeInAmount' => '2.00',
            'payoutAmount' => '2.00',
            'financedPolicies' => '2.00',
            'isCarLoan' => false,
            'lctApplies' => false,
            'fuelEfficient' => false,
            'gstFreeAmount' => '2.00',
            'paymentTerms' => 'In Arrears',
            'loanReason' => 'Other',
            'term' => '24',
            'paymentFrequency' => 'Weekly',
            'wholesaleRate' => '2.00',
            'balloon' => [
                'method' => '%',
                'amount' => '0.00',
                'percentage' => '50.00',
            ],
            'monthlyFee' => '444.00',
            'brokerage' => [
                'method' => '%',
                'amount' => '0.00',
                'percentage' => '50.00',
            ],
            'itcApplies' => false,
            'structuredPayments' => [],
        ];

        $calculator->save();

        Queue::fake(SyncTRODataToNodifiCrm::class);

        putJson(route('api.v2.calculators.structured-payments.calculator.create-or-update', [
            'application' => $application->guid,
            'calculator' => $calculator->id,
        ]), [
            'type' => CalculatorType::AmortisationCalculator->value,
            'input' => $updatedInput,
        ])
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => $response
                    ->assertJsonStructure(CalculatorData::structure())
                    ->assertJson([
                        'input' => $updatedInput,
                    ])
                    ->assertJson([
                        'type' => CalculatorType::AmortisationCalculator->value,
                    ])
            );

        Queue::assertPushed(SyncTRODataToNodifiCrm::class);
        Event::assertNotDispatched(
            fn (ApplicationCalculatorWasCreated $event) => $event->calculator->application->is($application)
        );
    });
});
