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

    public function generatePDF($filePath, $blade, $pdfData, $resource)
    {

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

        $resource->file_url = URL::to('/' . $filePath);
        $resource->save();

    }

    
    public static function applicationPDF($id)
    {
        // * do the application data here.



    }

    public static function quotePDF($id)
    {

        // * do the quote data here
        $quote = QuoteSetting::find($id);

        $quoteController = new QuoteController();
        $quoteController->runQuoteSetting($quote);
        
        if (!empty($quote->quote->results)) {
            
            $quoteResult = json_decode($quote->quote->results, true);

        }

        $pdfData = [

            'Applicant' => [
                'Name' => $quote->name,
                'Quote' => $quote->id,
            ],
            'Loan' => [
                'Loan Product' => $quote->loan_product,
                'Amount Required' => $quote->amount_required,
                'Term Requested' => $quote->term_requested,
                'Balloon' => $quote->balloon_requested,
            ],
            'Asset' => [
                'Asset Type' => $quote->asset_type,
                'Sub Asset Type' => $quote->sub_asset_type ?? 'N/A',
                'Vendor Type' => $quote->vendor_type,
                'Vehicle Condition' => $quote->vehicle_condition,
                'Year' => $quote->vehicle_year,
            ],
            'Product Comparison' => [
                $quoteResult
            ]

        ];

        return [
            'status' => 200,
            'data'   => $pdfData
        ];

  
        // $this->generatePDF($filePath, $blade, $pdfData, $resource);


    }
  

}
