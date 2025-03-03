<?php

namespace App\Http\Controllers;

use App\Quotes\Helpers\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function __invoke(Request $request): array
    {
        $fields = $this->getFieldsLists();
        $input = $this->setActualInputs($fields, $request->all());

        $data = Quote::getResults($input);

        $response = [];
        $response['id'] = '';
        $response['type'] = 'quotes';
        $response['attributes'] = $data;
        $response['attributes']['inputs'] = $input;

        return $response;
    }

    private function setActualInputs($fields, $requestInputs)
    {
        foreach ($requestInputs as $k => $v) {
            $fields[$k] = $v;
        }

        return $fields;
    }

    private function getFieldsLists()
    {
        return [
            'quote_type' => '',
            'loan_product' => '',
            'amount_required' => '',
            'term_requested' => '',
            'balloon_requested' => '',
            'payment_terms' => '',
            'residential_status' => '',
            'employment_type' => '',
            'credit_history' => '',
            'business_income_verification_method' => '',
            'credit_score_range' => '',
            'asset_type' => '',
            'sub_asset_type' => '',
            'vendor_type' => '',
            'vehicle_condition' => '',
            'vehicle_year' => '',
            'nvic' => '',
            'trade_low' => '',
            'trade_value' => '',
            'retail_value' => '',
            'dealer_retail' => '',
            'vehicle_make' => '',
            'vehicle_model' => '',
            'vehicle_variant' => '',
            'vehicle_series' => '',
            'vehicle_transmission' => '',
            'vehicle_fuel_type' => '',
            'vehicle_body_type' => '',
            'vehicle_glasses_description' => '',
            'vehicle_doors' => '',
            'vehicle_gross_mass' => '',
            'vehicle_rrp' => '',
            'guid' => '', // \Uuid::generate(4)->string,
            'quote-id' => '',
            'page' => '',
            // Quick Quote Inputs
            'requested_broker_fee' => '',
            'requested_writing_rate' => '',
            'customer_discount_rate' => '',
            'term_current_employment' => '',
            'previous_bankrupt' => '',
            'abn_registered_term' => '',
            'gst_registered_term' => '',
            'gap_between_jobs' => '',
            'deposit' => 0,
            'vehicle_purchase_price' => 0,
            'payout_amount' => 0,
            'trade_in_amount' => 0,
        ];
    }
}
