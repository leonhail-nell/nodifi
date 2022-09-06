<?php

use App\Models\Central\Lender;
use App\Models\Central\LenderFacet;
use Illuminate\Database\Seeder;

class BrokerBibleTestSeeder extends Seeder
{
    private const CONSUMER_SECURED_FACETS = [
        'asset-types',
        'age-of-vehicle',
        'balloon',
        'bank-statement-conduct',
        'bankruptcy',
        'certificate-of-currency',
        'court-actions',
        'credit-enquiries',
        'credit-score',
        'defaults',
        'employment',
        'supplemental-income',
        'lend-amounts',
        'loan-terms',
        'ltv-lvr',
        'negative-equity',
        'pay-day-lender',
        'pay-advance',
        'payout-fees',
        'payment-frequency',
        'private-sale',
        'refinance',
        'remote-location',
        'tiering',
        'upgrades',
        'visas',
        'income',
    ];

    private const CONSUMER_UNSECURED_FACETS = [
        'bank-statement-conduct',
        'bankruptcy',
        'credit-enquiries',
        'credit-score',
        'debt-to-income-ratio',
        'defaults',
        'employment',
        'first-time-lead',
        'joint-applications',
        'loan-reason',
        'loan-terms',
        'lend-amounts',
        'pay-day-lender',
        'payout-fees',
        'repayment-history',
        'security',
        'visas',
    ];

    private const COMMERCIAL_SECURED_FACETS = [
        'asset-types',
        'abn-gst-reg',
        'age-of-vehicle',
        'balloon',
        'bankruptcy',
        'credit-enquiries',
        'credit-score',
        'credit-score-type',
        'defaults',
        'deposit',
        'documents-required-full-doc',
        'early-pay-out-fees',
        'grey-imports',
        'lend-amounts',
        'loan-terms',
        'ltv-lvr',
        'private-sale-requirements',
        'refinance',
        'repairable-write-offs',
        'spousal-asset-backing',
        'warranties',
        'low-doc-applications',
        'sale-and-buyback',
        'self-doc-policy',
        'no-doc-applications',
        'start-up-policy',
    ];

    private const COMMERCIAL_UNSECURED_FACETS = [
        'bank-statement-conduct',
        'bankruptcy',
        'defaults',
        'credit-enquiries',
        'credit-score',
        'documents-required',
        'time-in-business',
        'lend-amounts',
        'loan-reason',
        'loan-terms',
        'payment-frequency',
        'payout-fees',
        'security',
        'low-doc-applications',
        'full-doc',
    ];

    public function run()
    {
        factory(Lender::class, 5)
            ->states('active', 'consumer', 'secured')
            ->create()
            ->each(function (Lender $lender) {
                foreach (static::CONSUMER_SECURED_FACETS as $type) {
                    factory(LenderFacet::class)->create([
                        'lender_id' => $lender->id,
                        'applicant_type' => 'Consumer',
                        'loan_type' => 'Secured',
                        'type' => $type,
                    ]);
                }
            });

        factory(Lender::class, 5)
            ->states('active', 'commercial', 'secured')
            ->create()
            ->each(function (Lender $lender) {
                foreach (static::COMMERCIAL_SECURED_FACETS as $type) {
                    factory(LenderFacet::class)->create([
                        'lender_id' => $lender->id,
                        'applicant_type' => 'Commercial',
                        'loan_type' => 'Secured',
                        'type' => $type,
                    ]);
                }
            });

        factory(Lender::class, 5)
            ->states('active', 'consumer', 'unsecured')
            ->create()
            ->each(function (Lender $lender) {
                foreach (static::CONSUMER_UNSECURED_FACETS as $type) {
                    factory(LenderFacet::class)->create([
                        'lender_id' => $lender->id,
                        'applicant_type' => 'Consumer',
                        'loan_type' => 'Unsecured',
                        'type' => $type,
                    ]);
                }
            });

        factory(Lender::class, 5)
            ->states('active', 'commercial', 'unsecured')
            ->create()
            ->each(function (Lender $lender) {
                foreach (static::COMMERCIAL_UNSECURED_FACETS as $type) {
                    factory(LenderFacet::class)->create([
                        'lender_id' => $lender->id,
                        'applicant_type' => 'Commercial',
                        'loan_type' => 'Unsecured',
                        'type' => $type,
                    ]);
                }
            });
    }
}
