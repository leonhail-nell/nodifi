<?php

namespace Database\Seeders\DataMassage;

use App\Models\Application\Sub;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 *  Seeder to update current records into new table schema
 *  in line with the Myapps 2 feature
 *  https://positivegroup.atlassian.net/browse/FLEX1-6900.
 *
 *  php artisan  tenants:seed --class="Database\Seeders\DataMassage\MyAppsPhaseTwoPatch" --tenants={TENANTGUID}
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
        $this
            ->updateApplications()
            ->updateCalculations()
            ->mapAssisterSubmissions()
            ->updateLoans();
    }

    private function updateApplications(): self
    {
        DB::table('applications as a')
            ->leftjoin('subs as s', 'a.id', '=', 's.application_id')
            ->leftJoin('leads as l', 'a.id', '=', 'l.application_id')
            ->update([

                // subs field to applications field

                'a.status' => DB::raw($this->setStatusStageQuery('status')),
                'a.stage' => DB::raw($this->setStatusStageQuery('stage')),
                'a.credit_officer_name' => DB::raw('s.credit_officer_name'),
                'a.settlement_officer_name' => DB::raw('s.settlement_officer_name'),
                'a.settlement_date' => DB::raw('s.settlement_date'),
                'a.approval_date' => DB::raw('s.approval_date'),
                'a.closed_date' => DB::raw('s.closed_date'),
                'a.approval_condition' => DB::raw('s.approval_conditions'), // included but not tag in P2
                'a.settlement_docs_req' => DB::raw('s.settlement_docs_req'), // included but not tag in P2

                // applications field to applications field

                'a.submitted_to_assister_date' => DB::raw('a.created_at'),
            ]);

        // update fields for submitted applications

        $subs = Sub::with('application')->whereNotNull('sf_lead')->get();

        foreach ($subs as $sub) {
            $sub->application()->first()->forceFill([
                'target' => ApplicationTarget::assister(),
                'locked' => 1,
            ])->save();
        }

        return $this;
    }

    private function updateCalculations(): self
    {
        DB::table('calculations as c')
            ->leftjoin('subs as s', 'c.application_id', '=', 's.application_id')
            ->update([
                'c.application_name' => DB::raw('s.primary_applicant_name'), // included but not tag in P2
                'c.app_loan_type' => DB::raw('s.loan_product'), // included but not tag in P2
            ]);

        return $this;
    }

    private function mapAssisterSubmissions(): self
    {
        $subsQuery = DB::table('subs as s')->select(
            's.application_id',
            DB::raw('1 as assister_id'), // for now id is 1 since all assister for now is nodifi and id of nodifi is 1
            DB::raw('1 as active'), // set default active
            DB::raw('(CASE WHEN sf_lead IS NOT NULL THEN sf_lead ELSE sf_scenario END) as "external_reference"'),
            DB::raw($this->setExternalData().' as "external_data"'),
            DB::raw('NOW() as created_at'),
            DB::raw('NOW() as updated_at')
        )
            ->whereNotIn('application_id', function ($sql) {
                $sql->select('application_id')->from('assister_submissions');
            })
            ->where(function ($query) {
                $query->whereNotNull('sf_lead')->orWhereNotNull('sf_scenario');
            });

        DB::table('assister_submissions')->insertUsing(
            ['application_id', 'assister_id', 'active', 'external_reference', 'external_data', 'created_at', 'updated_at'], $subsQuery);

        return $this;
    }

    private function updateLoans(): self
    {
        $subs = Sub::with('application')->get();

        foreach ($subs as $sub) {
            $loan = $sub->application()->with('loan')->first()->loan()->first();

            if ($loan !== null) {
                $actualTermMonths = $sub->loan_term ? str_replace(' months', '', $sub->loan_term) : $loan->actual_term_months;
                $personalLoanReason = $sub->unsecured_loan_reason ?? $loan->personal_loan_reason;
                $saleType = $sub->sale_type ?? $loan->sale_type;

                $loan->update([
                    'actual_required_loan_amount' => $sub->required_loan_amount,
                    'actual_payment_frequency' => $sub->payment_frequency,
                    'actual_monthly_payments' => $sub->regular_monthly_payment,
                    'actual_payment_terms' => $sub->payment_terms,
                    'actual_balloon' => $sub->balloon,
                    'actual_base_rate' => $sub->base_rate,
                    'actual_customer_rate' => $sub->loan_rate,
                    'actual_broker_commission_inc_gst' => $sub->brokerage_inc_gst,
                    'actual_term_months' => $actualTermMonths,
                    'actual_naf' => $sub->total_amount_financed,
                    'actual_bank_fees' => $sub->total_bank_fees,
                    'personal_loan_reason' => $personalLoanReason,
                    'sale_type' => $saleType,
                ]);
            }
        }

        return $this;
    }

    private function setExternalData(): string
    {
        return "
        IF((sf_lead IS NOT NULL AND sf_lead <> '') OR
           (sf_scenario IS NOT NULL AND sf_scenario <> '') OR
           (sf_opportunity IS NOT NULL AND sf_opportunity <> '') OR
           (application_number IS NOT NULL AND application_number <> ''), 
                CONCAT('{' , IF(sf_lead IS NOT NULL AND sf_lead <> '', CONCAT('\"sf-lead\":\"', sf_lead, '\"',   IF(sf_scenario IS NOT NULL AND sf_scenario <> '', ',', '')),''),
                             IF(sf_scenario IS NOT NULL AND sf_scenario <> '', CONCAT( '\"sf-case\":\"', sf_scenario, '\"'), ''),
                             IF(sf_opportunity IS NOT NULL AND sf_opportunity <> '', CONCAT(',', '\"sf-opportunity\":\"', sf_opportunity, '\"'), ''),
                             IF(application_number IS NOT NULL AND application_number <> '', CONCAT(',', '\"sf-application-number\":\"', application_number, '\"'), '')
                        , '}')
            , NULL)";
    }

    private function setStatusStageQuery($field): string
    {
        $closedLost = [
            'status' => 'Closed - Lost',
            'stage' => 'Lost',
        ];

        $closedWon = [
            'status' => 'Closed - Won',
            'stage' => 'Won',
        ];

        $newOpen = [
            'status' => 'Review',
            'stage' => 'Application Review',
        ];

        $default = [
            'status' => 's.status',
            'stage' => 's.stage',
        ];

        $draft = [
            'status' => 'Draft',
            'stage' => 'Active',
        ];

        return  '(CASE 
                WHEN s.status = "Closed" AND s.stage = "Lost" THEN "'.$closedLost[$field].'"
                WHEN s.status = "Closed" AND s.stage = "Won" THEN "'.$closedWon[$field].'"
                WHEN s.status = "NEW" OR s.stage = "Open" THEN "'.$newOpen[$field].'"
                ELSE
                    (CASE WHEN (s.status IS NOT NULL OR s.status != "") AND  (s.stage IS NOT NULL OR s.stage != "") THEN 
                    '.$default[$field].'
                    ELSE
                        (CASE WHEN s.sf_lead IS NOT NULL OR s.sf_lead != "" THEN 
                        "'.$newOpen[$field].'"
                        ELSE 
                            (CASE WHEN (l.expanded != 1 OR l.expanded IS NULL ) AND l.form = "Scenario" AND (s.sf_lead IS NULL OR s.sf_lead = "") THEN 
                            NULL 
                            ELSE
                                "'.$draft[$field].'"
                            END) 
                        END) 
                    END) 
                END)';
    }
}
