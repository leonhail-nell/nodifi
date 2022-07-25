<?php

use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 *  Seeder to update current records into new table schema
 *  in line with the Myapps 2 feature
 *  https://positivegroup.atlassian.net/browse/FLEX1-6900.
 *
 *  php artisan  tenants:seed --class=MyAppsPhaseOnePatch --tenants={TENANTGUID}
 */
class MyAppsPhaseOnePatch extends Seeder
{
    private $lenderQuoteAlgoData = null;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->command->info(
            'Start running Myapps 2 Phase 1 patch script'
        );
        $this->updateMappedFields();
        $this->updateSelectedLenderQuoteAlgoSlug();
    }

    /**
     * this will just update the new fields with
     * the value of old fields. Affect all records.
     */
    private function updateMappedFields()
    {
        $result = DB::table('loans')->update([
            'requested_term_months'          => DB::raw('quoted_term_months'),
            'requested_payment_terms'        => DB::raw('quoted_payment_terms'),
            'requested_balloon'              => DB::raw('quoted_balloon'),
            'requested_required_loan_amount' => DB::raw('lead_loan_amount'),
        ]);

        $this->command->info(
            "{$result} total records affected on updating fields: requested_term_months,  requested_payment_terms, requested_balloon, requested_required_loan_amount"
        );
    }

    /**
     * this will update the selected_lender_quote_algorithm_slug.
     */
    private function updateSelectedLenderQuoteAlgoSlug()
    {
        // let set all target to Lender as default
        $result = DB::table('applications')->update(['target'  => 'Lender']);

        $this->command->info(
            "$result total application records affected set to Lender"
        );

        // now lets update the target to Assister if loan.submit_to_lender = nodifi
        $result = DB::table('applications as a')
            ->join('loans as ln', 'a.id', '=', 'ln.application_id')
            ->where('ln.submit_to_lender', '=', 'nodifi')
            ->update(['a.target' => 'Assister']);

        $this->command->info(
            "{$result} total application records affected set to Assister"
        );

        // lets update selected_lender_quote_algorithm_slug base on the quoted_lender_selected
        // lets get all values in quoted_lender_selected
        $quoteLenders = DB::table('loans')
                        ->select('quoted_lender_selected')
                        ->groupBy('quoted_lender_selected')
                        ->get();

        foreach ($quoteLenders as $oldLender) {
            if (empty($oldLender->quoted_lender_selected)) {
                continue;
            }

            $quotedLenderSlug = $this->getLendersData($oldLender->quoted_lender_selected);

            // lets make sure it not empty
            if (empty($quotedLenderSlug)) {
                continue;
            }

            // for now lets just update regardless if personal or asset
            $result = DB::table('loans')
                ->where('quoted_lender_selected', '=', $oldLender->quoted_lender_selected)
                ->update(['selected_lender_quote_algorithm_slug' => $quotedLenderSlug]);

            $this->command->info(
                "{$result} records updated in selected_lender_quote_algorithm_slug which are {$oldLender->quoted_lender_selected} into {$quotedLenderSlug}"
            );
        }

        // during the update above all consider as all plenti is api-personal-plenti
        // this time we will update those wiht purchase and make it nod-asset-plenti
        $result = DB::table('loans as l')
            ->join('purchases as p', 'l.application_id', '=', 'p.application_id')
            ->where(fn ($q) => $q->where('p.kind_id', '<>', '')->orWhereNotNull('p.kind_id'))
            ->where('selected_lender_quote_algorithm_slug', 'api-personal-plenti')
            ->update(['selected_lender_quote_algorithm_slug' => 'nod-asset-plenti']);

        $this->command->info(
            "{$result} records updated in selected_lender_quote_algorithm_slug which are nod-asset-plenti"
        );

        // now time insert assister-submission
        $subsQuery = DB::table('subs as s')->select(
                            's.application_id',
                            DB::raw('1 as assiter_id'), // for now id is 1 since all assister for now is nodifi and id of nodifi is 1
                            DB::raw('1 as active'), // set default active
                            DB::raw("CONCAT( '{\"sf-lead\":\"', IFNULL(sf_lead, ''), '\",\"sf-scenario\": \"', IFNULL(sf_scenario, '') ,'\",\"sf-opportunity\": \"', IFNULL(sf_opportunity, ''), '\",\"sf-application-number\": \"', IFNULL(application_number, ''), '\"}') AS 'external_data'"),
                            DB::raw('NOW() as created_at'),
                            DB::raw('NOW() as updated_at')
                        )
                        ->join('loans as l', 's.application_id', '=', 'l.application_id')
                        ->leftJoin('assister_submissions as a', 's.application_id', '=', 'a.application_id')
                        ->where('submit_to_lender', '=', 'nodifi') // make sure we only insert record considered as assister
                        ->whereNull('a.application_id') // only application that are not present in the assiter_submission table
                        ->whereNotNull('sf_lead'); // sf_lead that have values are considered submitted to assister

        $result = DB::table('assister_submissions')->insertUsing(
            ['application_id', 'assister_id', 'active', 'external_data', 'created_at', 'updated_at'],
            $subsQuery
        );

        $this->command->info(
            "{$result} records inserted in assister_submissions"
        );

        // finally we update the reference, we dont what to load so much join so we run it separately
        DB::table('assister_submissions as a')
            ->join('applications as p', 'a.application_id', '=', 'p.id')
            ->update(['external_reference' => DB::raw('guid')]);
    }

    /**
     * get the lender information form lender algo table.
     */
    private function getLendersData($lenderVal, $isAsset = false)
    {
        $prefix = $isAsset ? 'api-personal' : 'nod-asset';

        //lets clean the lender value and make it a kebab case
        $lender = strtolower(DataHelpers::toKebabCase($this->toCorrectFormat($lenderVal)));

        // lets just make sure on other lender
        $lender = str_replace(['a-f-s', 'a-n-z', 'a-m-m-f', '-p-l'], ['afs', 'anz', 'ammf', ''], $lender);

        if (! $isAsset && in_array($lender, ['-society-one',  '-now-finance', '-plenti'])) {
            $prefix = 'api-personal';
        }

        //special case
        if (! $isAsset && $lender == '-wisr') {
            $prefix = 'nod-personal';
        }

        if (empty($this->lenderQuoteAlgoData)) {
            $this->lenderQuoteAlgoData = Resources::getModel('lender-quote-algorithms')->get();
        }

        return $this->lenderQuoteAlgoData->firstWhere('slug', $prefix.$lender)->slug ?? null;
    }

    /**
     * there are old values that are camelcase lets
     * put it back to correct form.
     */
    private function toCorrectFormat($value)
    {
        return ucwords(implode(' ', preg_split('/(?=[A-Z])/', $value)));
    }
}
