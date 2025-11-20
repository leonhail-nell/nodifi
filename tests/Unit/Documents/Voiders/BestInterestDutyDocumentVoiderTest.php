<?php

declare(strict_types=1);

namespace Feature\Documents\Voiders;

namespace Tests\Feature\Documents;

use App\Documents\Exceptions\DocumentVoiderException;
use App\Documents\Voiders\BestInterestDutyDocumentVoider;
use App\Models\Application\Application;
use App\Models\Application\BidLender;
use App\Nodifi\Enum\Values\PaymentTerm;
use Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(BestInterestDutyDocumentVoider::class, function () {
    it('throws when a document is not ready to be voided', function () {
        BestInterestDutyDocumentVoider::forApplication(createApplication())->void();
    })->throws(DocumentVoiderException::class, 'BID document cannot be voided yet, there is no reason to do so');

    it('should not void a document when it has not yet been sent', function () {
        expect(BestInterestDutyDocumentVoider::forApplication(createApplication())->reasons())->toBeEmpty();
    });

    it('should not have a void reason when the document has been sent but the loan actuals do not differ', function () {
        $app = createApplication();

        $app->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        expect(BestInterestDutyDocumentVoider::forApplication($app)->reasons())
            ->toHaveCount(0);
    });

    it('should have a void reason when the loan actuals differ', function () {
        $app = createApplication();

        $app->loan->update([
            'actual_term_months' => 72,
        ]);

        // Fake send the document
        $app->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        expect(BestInterestDutyDocumentVoider::forApplication($app)->reasons())
            ->toHaveCount(2)
            ->first()->__toString()->toBe('The `Term (months)` field is now `72` but `60` on the document.');
    });

    it('will create a new bid doc and new alternative bid lender', function () {
        $app = createApplication();

        $app->loan->update([
            'actual_term_months' => 72,
        ]);

        // Fake send the document
        $app->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        BestInterestDutyDocumentVoider::forApplication($app)->void();

        expect($app->bid()->count())->toBe(2)
            ->and($app->bidLenders()->count())->toBe(3);
    });

    it('will copy over existing details', function () {
        Date::setTestNow('2024-01-01');

        $app = createApplication();
        $existingBid = $app->bid;
        $existingAlternativeLender = $existingBid->alternative_lender;

        Date::setTestNow('2024-01-02');

        $app->loan->update([
            'actual_term_months' => 72,
        ]);

        // Fake send the document
        $app->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        BestInterestDutyDocumentVoider::forApplication($app)->void();

        $newBid = $app->bid;
        $newAlternativeLender = $newBid->alternative_lender;

        expect($existingBid->id)->not->toBe($newBid->id)
            ->and($newBid)
            ->recommendation_cost->toBe('The overall upfront cost of $750 for an application and $9 monthly account keeping fee falls in line with most other consumer loan lenders. However, they do not charge the applicant.')
            ->recommendation_priorities->toBe('The customer stated that they would like to have a competitive interest rate & not be charged any fees for making additional repayments or paying their consumer car loan out early than the loan term.')
            ->recommendation_needs_objectives->toBe('Plenti will allow Ben to refinance his current lease from St George which not all lenders will do.')
            ->recommendation_circumstances->toBe('The customer\'s personal circumstances have been considered, including their desire to refinance their current home loan which by reducing these repayments will help with the servicing when they lodge an application for their home loan.')
            ->recommendation_other->toBe('In addition to the above considerations, I have considered who will give the best chance of approval.')
            ->alternative_summary->toBe('Liberty was not selected as the primary lender due to my experience and conversation with Plenti and their willingness to refinance consumer loans which most consumer lenders do not do.')
            ->client_lender_preference->toBe('Plenti')
            ->why_this_lender->toBe('This is for a refinance and not all lenders refinance a vehicle for consumer finance.')
            ->client_budgeted_monthly_repayment->toBe(3000)
            ->client_additional_payments->toBe('They would like to')
            ->client_settlement->toBe('As soon as possible')
            ->customer_priorities_ratings->toBe('[Low Early Payout Fees,Lowest Repayments,Fast Settlement,Loan Flexibility,Maximum Pre-Approval Limit]')
            ->other_priorities->toBe('Not at this time.')
            ->referral_partner_name->toBe('Not Applicable')
            ->referral_fee_estimate->toBe('0.00')
            ->client_found_asset->toBe(0)
            ->asset_preference_type->toBe('Mitsubishi Trito')
            ->file_url->toBeNull()
            ->tmd_client_fit->toBe('No')
            ->tmd_client_recommendation_reason->toBe('Other')
            ->tmd_client_recommendation_reason_other->toBe('Safe and Reliable');

        expect($existingAlternativeLender->id)->not->toBe($newAlternativeLender->id)
            ->and($newAlternativeLender)
            ->lender_name->toBe('Macquarie')
            ->loan_term->toBe('72')
            ->rate_range_from->toBe('5.45')
            ->rate_range_to->toBe('7.45')
            ->payment_range_from->toBe('604.16')
            ->payment_range_to->toBe('633.32')
            ->required_loan_amount->toBe('30000.00')
            ->loan_fees_amount->toBe('1149.00')
            ->total_loan_amount->toBe('31149.00')
            ->total_cost_range_from->toBe('36249.81')
            ->total_cost_range_to->toBe('37999.33')
            ->brokerage_commission_from->toBe('0.00')
            ->brokerage_commission_to->toBe('1478.34')
            ->origination_fee->toBe('650.00')
            ->establishment_fee->toBe('499.00')
            ->risk_fee->toBe('499.00')
            ->ppsr_fee->toBe('0.00')
            ->monthly_account_fee->toBe('9.90')
            ->payment_terms->toBe('In Arrears')
            ->base_rate->toBe('9.50')
            ->customer_rate->toBe('9.50')
            ->total_commission->toBe('3479.00')
            ->monthly_payment->toBe('6579.00');
    });

    it('will return no reasons if the BID data is missing', function () {
        Date::setTestNow('2024-01-01');

        $app = createApplication();
        $app->bid->primary_lender->delete();
        $app->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        expect(BestInterestDutyDocumentVoider::forApplication($app)->reasons())
            ->toHaveCount(0);
    });

    it('should not have a void reason when the document has been sent but the loan actual fees are empty', function () {
        $app = createApplication();

        $app->bid->bidLenders()->primary()->update([
            'risk_fee' => null,
            'ppsr_fee' => null,
            'monthly_account_fee' => null,
        ]);

        $app->refresh();

        $app->loan->update([
            'actual_account_fee' => null,
            'actual_risk_fee' => null,
            'actual_ppsr_fee' => null,
        ]);

        $app->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        expect(BestInterestDutyDocumentVoider::forApplication($app)->reasons())
            ->toHaveCount(0);
    });

    it('should not have a void reason when the document has been sent and the loan amounts', function () {
        $app = createApplication();

        $app->bid->bidLenders()->primary()->update([
            'balloon_amount' => 11_500.00,
            'required_loan_amount' => 1_234.00,
            'total_loan_amount' => 3_702.00,
            'origination_fee' => 1_234.00,
            'establishment_fee' => 1_234.00,
            'total_commission' => 4_063.00,
        ]);

        $app->refresh();

        $app->loan->update([
            'actual_balloon' => 11_500,
            'actual_required_loan_amount' => 1_234,
            'actual_total_amount_financed' => 3_702,
            'actual_broker_fee' => 1_234,
            'actual_bank_fees' => 1_234,
        ]);

        $app->bid->update([
            'document_sent_at' => Date::now(),
        ]);

        expect(BestInterestDutyDocumentVoider::forApplication($app)->reasons())
            ->toHaveCount(0);
    });
});

function createApplication(): Application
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
