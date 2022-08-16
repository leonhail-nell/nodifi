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
 *  php artisan  tenants:seed --class=MyAppsPhaseOnePatch --tenants={TENANTGUID}
 */
class MyAppsPhaseOnePatch extends Seeder
{
    private $map = [
        'Angle' => 'nod-asset-angle',
        'ANZ Edge' => 'nod-asset-anz-edge',
        'ANZ Other Wheels' => 'nod-asset-anz-other-wheels',
        'Macquarie' => 'nod-asset-macquarie',
        'Pepper' => 'nod-asset-pepper',
        'Metro' => 'nod-asset-metro',
        'Capital' => 'nod-asset-capital',
        'First Mac' => 'nod-asset-first-mac',
        'Nab' => 'nod-asset-nab',
        'Westpac' => 'nod-asset-westpac',
        'Plenti' => 'nod-asset-plenti',
        'Pepper Consumer' => 'nod-asset-pepper-consumer',
        'Liberty' => 'nod-asset-liberty',
        'Liberty Commercial' => 'nod-asset-liberty-commercial',
        'AMMF' => 'nod-asset-ammf',
        'AFS' => 'nod-asset-afs',
        'Latitude' => 'nod-asset-latitude',
        'Wisr Auto' => 'nod-asset-wisr-auto',
        'Resimac' => 'nod-asset-resimac',
        'Morris' => 'nod-asset-morris',
        'Wisr PL' => 'nod-personal-wisr',
        'Society One' => 'api-personal-society-one',
        'SocietyOne' => 'api-personal-society-one',
        // 'Plenti' => 'api-personal-plenti', // intentionally omitted, there is a unique condition in run() that covers this
        'Now Finance' => 'api-personal-now-finance',
        'NowFinance' => 'api-personal-now-finance',
        'Grow' => 'nod-asset-grow',
        'Flexi Commercial' => 'nod-asset-flexi-commercial',
        'Selfco Leasing' => 'nod-asset-selfco-leasing',
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('loans')->update([
            'requested_term_months'                 => DB::raw('quoted_term_months'),
            'requested_payment_terms'               => DB::raw('quoted_payment_terms'),
            'requested_balloon'                     => DB::raw('quoted_balloon'),
            'requested_required_loan_amount'        => DB::raw('lead_loan_amount'),
            'requested_broker_fee'                  => DB::raw('quoted_broker_fee'),
        ]);

        $loans = Loan::whereIn('quoted_lender_selected', array_keys($this->map))->get();

        foreach($loans as $loan) {
            
            $slug = $this->map[$loan->quoted_lender_selected];

            $loan->selected_lender_quote_algorithm_slug = $slug;

            // unique conditon to differentiate plenti lender quote algothim slugs

            if ($loan->quoted_lender_selected == 'Plenti' && $loan->loan_type == "Unsecured") {
                $loan->selected_lender_quote_algorithm_slug = "api-personal-plenti";
            }

            $loan->save();
        }
    }

}
