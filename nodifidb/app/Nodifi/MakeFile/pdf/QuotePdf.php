<?php

namespace App\Nodifi\MakeFile\pdf;

use App\Nodifi\Service;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Controllers\GeneratePDFController;
use App\Models\Application\QuoteSetting;

use URL;

class QuotePdf
{

    public static function pdf($request)
    {

        $id = $request['quote-setting-id'];
        $file = $request['file'];
        $selectedLenders = $request['selected-lenders'];

        $host = request()->getHost();
        $tenant = tenancy()->findByDomain($host);

        $qs = QuoteSetting::find($id);

        // * get the quote result
        if (is_null($qs->quote)) {
            abort(400, 'Unable to generate PDF. Quote record does not exist');
        }

        $quoteResult = json_decode($qs->quote->results, true);

        $quoteLenders = [];
        foreach ($quoteResult['lenders'] as $key => $qr) {
            
            if (in_array($key, $selectedLenders)) {
                
                $quoteLenders[] = $qr;

            }

        }

        $pdfData = [
            'Quote ID' => '#000' . $qs->id . ' - ' . $qs->name,
            'Preferred Loan Requirements' => [
                'Date Calculated' => date('d/m/Y'),
                'Loan Type' => str_replace('Secured', '', $qs->loan_product),
                'Loan Term' => $qs->term_requested . ' Months',
                'Payment Terms' => $qs->payment_terms,
                'Balloon' => '$'. number_format($qs->balloon_requested),
                'Purchase Price' => '$'. number_format($qs-> vehicle_purchase_price),
                'Deposit / Trade' =>'$'. number_format(($qs->deposit + $qs->trade_value) - $qs->payout_amount),
                'Loan Amount' => '$'. number_format($qs-> amount_required),
            ],
            'Purchase Details' => [
                'Asset Type' => $qs->asset_type,
                'Vendor Type' => $qs->vendor_type,
                'Condition' => $qs->vehicle_condition,
                'Year' => $qs->vehicle_year,
                'Make' => $qs->vehicle_make,
                'Model' => $qs->vehicle_model,
                'Variant' => $qs->vehicle_variant,
                'NVIC Number' => $qs->nvic,
            ],
            'Key Information' => [
                'Income Verification' => $qs->business_income_verification_method,
                'ABN Reg. Date' => $qs->abn_registered_term,
                'GST Reg. Date' => $qs->gst_registered_term,
                'Residential Status' => $qs->residential_status,
                'Employment Type' => $qs->employment_type,
                'Credit History' => $qs->credit_history,
                'Previous Bankrupt' => $qs->previous_bankrupt,
                'Est. Comp Credit Score' => $qs->credit_score_range
            ],
            'Product Comparison' => [
                $quoteLenders
            ]

        ];

        if (array_key_exists('test-mode', $request) && $request['test-mode'] == 1) {
                 
            return [
                'status' => 200,
                'data'   => $pdfData
            ];

        }

        $fileName = "$file.pdf";
        $blade = "pdf.$file";
        $filePath = "tenant/" . $tenant->id . "/files/" . $file . "/$qs->guid/" . $fileName;

        GeneratePDFController::generatePDF($filePath, $blade, $pdfData, $qs);

        return [
            'status' => 200,
            'data'   => [
                'file-url' => URL::to('/'. $filePath)
            ]
        ];
    }

}
