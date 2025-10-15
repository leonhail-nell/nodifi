<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Actions\UpdateLoanFromLoanCalculator;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\NodifiCRM\Jobs\SyncTRODataToNodifiCrm;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('Calculators', 'AmortisationCalculator');

describe(UpdateLoanFromLoanCalculator::class, function () {
    it('requires authorisation to update the loan from loan calculator', function () {
        test()->travelTo('2024-10-08');

        $application = Application::factory()
            ->owned()
            ->has(Calculator::factory()->amortisation())
            ->has(Loan::factory())
            ->create();

        postJson(route('api.v2.applications.structured-payments.populate-loan', $application))
            ->assertUnauthorized();
    });

    it('disallows updating an application belonging to another user', function () {
        test()->travelTo('2024-10-08');

        Passport::actingAs(test()->resolveActor('user'));

        $application = Application::factory()
            ->owned()
            ->has(Calculator::factory()->amortisation())
            ->has(Loan::factory())
            ->create();

        postJson(route('api.v2.applications.structured-payments.populate-loan', $application))
            ->assertForbidden();
    });

    it('handles application without loan', function () {
        test()->travelTo('2024-10-08');

        Passport::actingAs($actor = test()->resolveActor('user'));

        $application = Application::factory()
            ->owned($actor)
            ->has(Calculator::factory()->amortisation())
            ->create();

        postJson(route('api.v2.applications.structured-payments.populate-loan', $application), [
            'type' => ProductType::ChattelMortgageSSA->value,
            'estimatedSettlementDate' => '2024-10-08',
            'purchaseAmount' => '65000.00',
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'term' => '60',
            'paymentFrequency' => PaymentFrequency::Monthly->value,
            'wholesaleRate' => '8.54',
            'balloon' => [
                'method' => '$',
                'amount' => '10000.00',
            ],
            'brokerage' => [
                'method' => '$',
                'amount' => '2000.00',
            ],
        ])->assertNotFound();
    });

    it('correctly updates the loan from loan calculator', function () {
        test()->travelTo('2024-10-08');

        Passport::actingAs($actor = test()->resolveActor('user'));

        $application = Application::factory()
            ->owned($actor)
            ->has(Calculator::factory()->amortisation())
            ->has(Loan::factory())
            ->create();

        postJson(route('api.v2.applications.structured-payments.populate-loan', [
            'application' => $application,
        ]), [
            'type' => ProductType::ChattelMortgageSSA->value,
            'estimatedSettlementDate' => '2024-10-08',
            'purchaseAmount' => '65000.00',
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'term' => '60',
            'paymentFrequency' => PaymentFrequency::Monthly->value,
            'wholesaleRate' => '8.54',
            'balloon' => [
                'method' => '$',
                'amount' => '10000.00',
            ],
            'brokerage' => [
                'method' => '$',
                'amount' => '2000.00',
            ],
        ])->assertNoContent();

        expect($application->loan->fresh())
            ->loan_type->toBe('Asset Finance')
            ->actual_term_months->toBe(60)
            ->actual_balloon->toBe(10_000.00)
            ->actual_customer_rate->toBe(9.71)
            ->actual_base_rate->toBe(8.54)
            ->actual_broker_commission_inc_gst->toBe(2_200.00)
            ->actual_payment_frequency->toBe('Monthly')
            ->actual_payment_terms->toBe('In Arrears')
            ->actual_account_fee->toBe(0.00)
            ->actual_monthly_payments->toBe(1241.71);
    });

    it('handles application without loan calculator', function () {
        Queue::fake([
            CreateFoldersForApplication::class,
            SyncTRODataToNodifiCrm::class,
        ]);

        test()->travelTo('2024-10-08');

        Passport::actingAs($actor = test()->resolveActor('user'));

        $application = Application::factory()
            ->owned($actor)
            ->has(Loan::factory())
            ->create();

        postJson(route('api.v2.applications.structured-payments.populate-loan', $application), [
            'type' => ProductType::ChattelMortgageSSA->value,
            'estimatedSettlementDate' => '2024-10-08',
            'purchaseAmount' => '65000.00',
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'term' => '60',
            'paymentFrequency' => PaymentFrequency::Monthly->value,
            'wholesaleRate' => '8.54',
            'balloon' => [
                'method' => '$',
                'amount' => '10000.00',
            ],
            'brokerage' => [
                'method' => '$',
                'amount' => '2000.00',
            ],
        ])->assertNoContent();

        expect($application->calculators()->amortisationSchedule()->forLoan()->first())
            ->not->toBeNull()
            ->type->toBe(CalculatorType::AmortisationCalculator)
            ->input->toBeInstanceOf(AmortisationFormData::class)
            ->input->type->toBe(ProductType::ChattelMortgageSSA)
            ->input->estimatedSettlementDate->toEqual(Date::parse('2024-10-08'))
            ->input->purchaseAmount->toBe('65000.00')
            ->input->paymentTerms->toBe(PaymentTerm::inArrears())
            ->input->term->toBe('60')
            ->input->paymentFrequency->toBe(PaymentFrequency::Monthly)
            ->input->wholesaleRate->toBe('8.54')
            ->input->balloon->amount->toBe('10000.00')
            ->input->brokerage->amount->toBe('2000.00');

        expect($application->loan->fresh())
            ->loan_type->toBe('Asset Finance')
            ->actual_term_months->toBe(60)
            ->actual_balloon->toBe(10_000.00)
            ->actual_customer_rate->toBe(9.71)
            ->actual_base_rate->toBe(8.54)
            ->actual_broker_commission_inc_gst->toBe(2_200.00)
            ->actual_payment_frequency->toBe('Monthly')
            ->actual_payment_terms->toBe('In Arrears')
            ->actual_account_fee->toBe(0.00)
            ->actual_monthly_payments->toBe(1241.71);
    });

    it('correctly updates the application loan calculator', function () {
        test()->travelTo('2024-10-08');

        Passport::actingAs($actor = test()->resolveActor('user'));

        $application = Application::factory()
            ->owned($actor)
            ->has(Calculator::factory()->amortisation())
            ->has(Loan::factory())
            ->create();

        postJson(route('api.v2.applications.structured-payments.populate-loan', [
            'application' => $application,
        ]), [
            'type' => ProductType::ChattelMortgageSSA->value,
            'estimatedSettlementDate' => '2024-10-08',
            'purchaseAmount' => '65000.00',
            'paymentTerms' => PaymentTerm::inArrears()->value,
            'term' => '60',
            'paymentFrequency' => PaymentFrequency::Monthly->value,
            'wholesaleRate' => '8.54',
            'balloon' => [
                'method' => '$',
                'amount' => '10000.00',
            ],
            'brokerage' => [
                'method' => '$',
                'amount' => '2000.00',
            ],
        ])->assertNoContent();

        expect($application->calculators()->amortisationSchedule()->forLoan()->first())
            ->not->toBeNull()
            ->type->toBe(CalculatorType::AmortisationCalculator)
            ->input->toBeInstanceOf(AmortisationFormData::class)
            ->input->type->toBe(ProductType::ChattelMortgageSSA)
            ->input->estimatedSettlementDate->toEqual(Date::parse('2024-10-08'))
            ->input->purchaseAmount->toBe('65000.00')
            ->input->paymentTerms->toBe(PaymentTerm::inArrears())
            ->input->term->toBe('60')
            ->input->paymentFrequency->toBe(PaymentFrequency::Monthly)
            ->input->wholesaleRate->toBe('8.54')
            ->input->balloon->amount->toBe('10000.00')
            ->input->brokerage->amount->toBe('2000.00');

        expect($application->loan->fresh())
            ->loan_type->toBe('Asset Finance')
            ->actual_term_months->toBe(60)
            ->actual_balloon->toBe(10_000.00)
            ->actual_customer_rate->toBe(9.71)
            ->actual_base_rate->toBe(8.54)
            ->actual_broker_commission_inc_gst->toBe(2_200.00)
            ->actual_payment_frequency->toBe('Monthly')
            ->actual_payment_terms->toBe('In Arrears')
            ->actual_account_fee->toBe(0.00)
            ->actual_monthly_payments->toBe(1241.71);
    });
});
