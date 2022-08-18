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
        
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // update applications
         DB::table('applications as a')
            ->leftjoin('subs as s', 'a.id', '=', 's.application_id')
            ->leftJoin('leads as l' , 'a.id', '=', 'l.application_id')
            ->update([
                'a.status'                   => DB::raw('(CASE WHEN s.status IS NOT NULL OR s.status != "" THEN 
                                                            s.status 
                                                        ELSE
                                                            (CASE WHEN s.sf_lead IS NOT NULL OR s.sf_lead != "" THEN 
                                                                "Review" 
                                                            ELSE 
                                                                (CASE WHEN l.expanded != 1 AND l.form = "Scenario" THEN 
                                                                    NULL 
                                                                ELSE
                                                                    "Draft" 
                                                                END) 
                                                            END) 
                                                            END)'),
                'a.stage'                    =>  DB::raw('(CASE WHEN s.stage IS NOT NULL OR s.stage != "" THEN 
                                                        s.stage 
                                                    ELSE
                                                        (CASE WHEN s.sf_lead IS NOT NULL OR s.sf_lead != "" THEN 
                                                            "Application Review" 
                                                        ELSE 
                                                            (CASE WHEN l.expanded != 1 AND l.form = "Scenario" THEN 
                                                                NULL 
                                                            ELSE
                                                                "Active" 
                                                            END) 
                                                        END) 
                                                    END)'),
                'a.credit_officer_name'      => DB::raw('s.credit_officer_name'),
                'a.settlement_officer_name'  => DB::raw('s.settlement_officer_name'),
                'a.settlement_date'          => DB::raw('s.settlement_date'),
                'a.created_at'               => DB::raw('s.application_created_date'),
                'a.approval_date'            => DB::raw('s.approval_date'),
                'a.closed_date'              => DB::raw('s.closed_date'),
                'a.approval_condition'       => DB::raw('s.approval_conditions'), // included but not tag in P2
                'a.settlement_docs_req'      => DB::raw('s.settlement_docs_req'),// included but not tag in P2
            ]);


            // update calculation
            DB::table('calculations as c')
            ->leftjoin('subs as s', 'c.application_id', '=', 's.application_id')
            ->update([
                'c.application_type' => DB::raw('s.application_type'),
                'c.application_name' => DB::raw('s.primary_applicant_name'), // included but not tag in P2
                'c.app_loan_type'    => DB::raw('s.loan_product'), // included but not tag in P2
            ]);

            // At this moment we consider all entries in subs as Assister Submission
            $subsQuery = DB::table('subs as s')->select(
                's.application_id',
                DB::raw('1 as assiter_id'), // for now id is 1 since all assister for now is nodifi and id of nodifi is 1
                DB::raw('1 as active'), // set default active
                DB::raw("CONCAT( '{\"sf-lead\":\"', IFNULL(sf_lead, ''), '\",\"sf-scenario\": \"', IFNULL(sf_scenario, '') ,'\",\"sf-opportunity\": \"', IFNULL(sf_opportunity, ''), '\",\"sf-application-number\": \"', IFNULL(application_number, ''), '\"}') AS 'external_data'"),
                DB::raw('NOW() as created_at'),
                DB::raw('NOW() as updated_at')
            );
            DB::table('assister_submissions')->insertUsing(
                ['application_id', 'assister_id', 'active', 'external_data', 'created_at', 'updated_at'], $subsQuery);



            /**
             * SCRIPTS BELOW ARE NOT TAGGED FOR P2 BUT ADDED HERE AS AGREED BY BE's
             */

             // update loans
            DB::table('loans as l')
            ->leftjoin('subs as s', 'l.application_id', '=', 's.application_id')
            ->update([
                'l.actual_required_loan_amount'      => DB::raw('s.required_loan_amount'),
                'l.actual_payment_frequency'         => DB::raw('s.payment_frequency'),
                'l.actual_monthly_payments'          => DB::raw('s.regular_monthly_payment'),
                'l.actual_payment_terms'             => DB::raw('s.payment_terms'),
                'l.actual_balloon'                   => DB::raw('s.balloon'),
                'l.actual_base_rate'                 => DB::raw('s.base_rate'),
                'l.actual_customer_rate'             => DB::raw('s.loan_rate'),
                'l.actual_broker_commission_inc_gst' => DB::raw('s.brokerage_inc_gst'),
                'l.sale_type'                        => DB::raw('s.sale_type'),
                'l.actual_bank_fees'                 => DB::raw('s.quoted_bank_fees'),
                'l.personal_loan_reason'             => DB::raw('s.unsecured_loan_reason'),
                'l.actual_term_months'               => DB::raw('s.loan_term'),
                'l.actual_naf'                       => DB::raw('s.total_amount_financed'),
                'l.actual_bank_fees'                 => DB::raw('s.total_bank_fees'),
            ]);

       
    }


}
