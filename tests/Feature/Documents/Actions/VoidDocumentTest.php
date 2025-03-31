<?php

declare(strict_types=1);

use App\Documents\Actions\VoidDocument;
use App\Models\Application\Application;
use App\Models\Application\BidLender;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(VoidDocument::class, function () {
    it('does not void anything if the details have not changed', function () {
        app(VoidDocument::class)->__invoke($app = createApplicationForBid());

        expect($app->bid()->count())->toBe(1)
            ->and($app->bidLenders()->count())->toBe(2);
    });

    it('voids if the loan details have changed', function () {
        $app = createApplicationForBid();

        $app->loan->updateQuietly([
            'actual_term_months' => 72,
        ]);

        // Fake send the BID doc
        $app->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        app(VoidDocument::class)->__invoke($app);

        expect($app->bid()->count())->toBe(2)
            ->and($app->bidLenders()->count())->toBe(3);
    });

    it('voids broker acknowledgement if the lender has changed', function () {
        $app = createApplicationWithBrokerAcknowledgements();

        $app->loan->updateQuietly([
            'actual_lender_id' => 1,
        ]);

        app(VoidDocument::class)->__invoke($app);

        expect($app->brokerAcknowledgements->filter(fn ($acknowledgement) => $acknowledgement->isCurrent()))->count()->toBe(0);
    });

    it('voids broker acknowledgement if business name has changed', function () {
        $app = createApplicationWithBrokerAcknowledgements();

        $business = $app->businesses->first();

        $business->update([
            'business_legal_name' => 'Terra',
        ]);

        app(VoidDocument::class)->__invoke($app);

        expect($app->brokerAcknowledgements->filter(fn ($acknowledgement) => $acknowledgement->isCurrent()))->count()->toBe(0);
    });

    it('does not void broker acknowledgement if observed fields have not changed', function () {
        $app = createApplicationWithBrokerAcknowledgements();

        $person = $app->people->first();

        $person->update([
            'marital_status' => 'Widow',
        ]);

        app(VoidDocument::class)->__invoke($app);

        expect($person->brokerAcknowledgement->isCurrent())->toBe(true);
    });
});

function createApplicationForBid(): Application
{
    $app = Application::factory()
        ->withLoanSelectedLenderPlenti([
            'actual_term_months' => 60,
            'actual_balloon' => null,
            'actual_required_loan_amount' => 30000.0,
            'ppsr_fee_financed' => false,
            'risk_fee_financed' => false,
            'origination_fee_financed' => true,
            'bank_fees_financed' => true,
            'other_bank_fees_financed' => false,
            'actual_broker_fee' => 650.0,
            'actual_bank_fees' => 499.0,
            'actual_risk_fee' => 499.0,
            'actual_ppsr_fee' => 0.00,
            'actual_account_fee' => 9.90,
            'actual_payment_terms' => PaymentTerm::inArrears(),
            'actual_base_rate' => 9.50,
            'actual_customer_rate' => 9.50,
            'actual_broker_commission_inc_gst' => 7890.00,
            'actual_monthly_payments' => 6579.0,
            'actual_lender_rebate' => -5061.0,
        ])
        ->withBid([
            'client_budgeted_monthly_repayment' => 3000,
        ])
        ->create();

    $app->owner()->associate(
        User::factory()->active()->bid()->create()
    )->save();

    // Ensure that the factory produces consistent results.
    $app->bid->bidLenders()->save(BidLender::factory()->plenti()->make([
        'loan_term' => '60',
        'balloon_amount' => null,
    ]));

    $app->bid->bidLenders()->save(BidLender::factory()->macquarie()->alternative()->make([
        'loan_term' => '72',
        'balloon_amount' => null,
    ]));

    return $app;
}

function createApplicationWithBrokerAcknowledgements(?string $status = null): Application
{
    $application = Application::factory()->commercialEntity()->create();

    $application->loan->update([
        'actual_lender_id' => 11,
    ]);

    $person = $application->people->first();
    $business = $application->businesses->first();

    $person->brokerAcknowledgements()->create([
        'application_id' => $application->id,
        'first_name' => $person->first_name,
        'last_name' => $person->last_name,
        'email' => $person->email,
        'phone' => $person->mobile_phone,
        'status' => $status ?? 'Current',
        'lender' => 'Plenti',
        'business_name' => $business->business_legal_name,
    ]);

    return $application;
}
