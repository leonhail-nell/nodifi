<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Traits\BidPDF;

use PDF;
use URL;

use Carbon\Carbon;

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

    }
  

}
