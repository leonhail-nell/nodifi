<?php

use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Application\Loan;

/**
 *  Seeder to update current records into new table schema
 *  in line with the Myapps 2 feature
 *  https://positivegroup.atlassian.net/browse/FLEX1-6900.
 *
 *  php artisan  tenants:seed --class=MyAppsPhaseTwoPatch --tenants={TENANTGUID}
 */
class MyAppsPhaseTwoPatch extends Seeder
{
    private $mapFields = [
        // tagged as phase 2 fields
            'application_type'         => ['calculations'         => 'application-type'],
            'status'                   => ['applications'         => 'status'],
            'stage'                    => ['applications'         => 'stage'],
            'sf_opportunity'           => ['assister_submissions' => 'sf-opportunity'],
            'credit_officer_name'      => ['applications'         => 'credit-officer-name'],
            'settlement_officer_name'  => ['applications'         => 'settlement-officer-name'],
            'settlement_date'          => ['applications'         => 'settlement-date'],
            'application_created_date' => ['applications'         => 'settlement-officer-name'],
            'approval_date'            => ['applications'         => 'approval-date'],
            'closed_date'              => ['applications'         => 'closed-date'],
            'application_number'       => ['assister_submissions' => 'application_number'],
        // other fields but not tagged as phase 3
            'required_loan_amount'    => ['loans'                => 'actual-required-loan-amount'],
            'payment_frequency'       => ['loans'                => 'actual-payment-frequency'],
            'lender'                  => ['lender_submissions'   => 'external-reference'],
            'regular_monthly_payment' => ['loans'                => 'actual-monthly-payments'],
            'payment_terms'           => ['loans'                => 'actual-payment-terms'],
            'balloon'                 => ['loans'                => 'actual-balloon'],
            'base_rate'               => ['loans'                => 'actual-base-rate'],
            'loan_rate'               => ['loans'                => 'actual-customer-rate'],
            'brokerage_inc_gst'       => ['loans'                => 'actual-broker-commission-inc-gst'],
            'quoted_bank_fees'        => ['loans'                => 'actual-bank-fees'],
            'sale_type'               => ['loans'                => 'sale-type'],
            'unsecured_loan_reason'   => ['loans'                => 'personal-loan-reason'],
            'primary_applicant_name'  => ['calculations'         => 'application-name'],
            'sf_lead'                 => ['assister_submissions' => 'sf-lead'],
            'sf_scenario'             => ['assister_submissions' => 'sf-scenario'],
            'loan_reference'          => ['loans'                => 'actual-naf'],
            'loan_product'            => ['loans'                => 'actual-bank-fees'],
            'loan_term'               => ['loans'                => 'actual-bank-fees'],
            'total_amount_financed'   => ['loans'                => 'actual-term-months'],
            'total_bank_fees'         => ['loans'                => 'actual-bank-fees'],
            'approval_condition'      => ['applications'         => 'approval-condition'],
            'settlement_docs_req'     => ['applications'         => 'settlement-docs-req'],
        ];
        
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       
    }

}
