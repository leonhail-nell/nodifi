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
            'application_type' => ['calculations' => 'applicationtype'],
            'status',
            'stage',
            'sf_opportunity',
            'credit_officer_name',
            'settlement_officer_name',
            'settlement_date',
            'application_created_date',
            'approval_date',
            'closed_date',
            'application_number',
        // other fields but not tagged as phase 3
            'required_loan_amount',
            'payment_frequency',
            'lender',
            'regular_monthly_payment',
            'payment_terms',
            'balloon',
            'base_rate',
            'loan_rate',
            'brokerage_inc_gst',
            'quoted_bank_fees',
            'sale_type',
            'unsecured_loan_reason',
            'primary_applicant_name',
            'sf_lead',
            'sf_scenario',
            'loan_reference',
            'loan_product',
            'loan_term',
            'total_amount_financed',
            'total_bank_fees',
            'approval_condition',
            'settlement_docs_req',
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
