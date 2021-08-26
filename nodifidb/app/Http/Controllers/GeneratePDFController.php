<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Traits\BidPDF;

use PDF;
use URL;

use Carbon\Carbon;
use App\Models\Application\QuoteSetting;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;

class GeneratePDFController extends Controller
{

    // * Use this method to generate the pdf

    public static function generatePDF($filePath, $blade, $pdfData, $resource, $isSave = false)
    {

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $pdf = PDF::loadView("$blade", compact('pdfData'));

        $pdf->setPaper('a4');
        $pdf->setOption('margin-left', 0)
        ->setOption('margin-right', 0)
        ->setOption('margin-top', 0)
        ->setOption('margin-bottom', 0)
        ->setOption('dpi', 96)
        ->setOption('disable-smart-shrinking', true)
            ->setOption('zoom', env('WKHTML_TO_PDF_ZOOM', 1));
        $pdf->save($filePath);

        Log::info('PDF has been successfully generated. File Path => '. $filePath);

        if($isSave){
            $resource->file_url = URL::to('/' . $filePath);
            $resource->save();
            Log::info('PDF has been successfully saved. File Url => ' . $resource->file_url);
        }

    }

    
    public static function applicationPDF($id)
    {
        // * do the application data here.



    }

    public static function quotePDF($request)
    {
        $id = $request['quote-setting-id'];
        $file = $request['file'];

        $host = request()->getHost();
        $tenant = tenancy()->findByDomain($host);

        $qs = QuoteSetting::find($id);

        // * get the quote result
        if (is_null($qs->quote)) {
            abort(400, 'Quote record does not exist');
        }

        $quoteResult = json_decode($qs->quote->results, true);

        $pdfData = [
            'Quote ID' => '#000'. $qs->id .' - '. $qs->name,
            'Preferred Loan Requirements' => [
                'Date Calculated' => date('d/m/Y'),
                'Loan Type' => str_replace('Secured','',$qs->loan_product),
                'Loan Term' => $qs->term_requested . ' Months',
                'Payment Terms' => $qs->payment_terms,
                'Balloon' => $qs->balloon_requested,
                'Purchase Price' => $qs->vehicle_purchase_price,
                'Deposit / Trade' => ($qs->deposit + $qs->trade_value) - $qs->payout_amount,
                'Loan Amount' => $qs->amount_required,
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
                $quoteResult
            ]

        ];

        // return [
        //     'status' => 200,
        //     'data'   => $pdfData
        // ];

        $fileName = "$file.pdf";
        $blade = "pdf.$file";
        $filePath = "tenant/" . $tenant->id . "/files/" . $file . "/$qs->guid/" . $fileName;

        self::generatePDF($filePath, $blade, $pdfData, $qs);

        return [
            'status' => 200,
            'data'   => [
                'file-url' => $filePath
            ]
        ];


    }
  

}
