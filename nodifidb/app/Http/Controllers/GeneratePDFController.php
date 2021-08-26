<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use PDF;
use URL;
class GeneratePdfController extends Controller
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
  

}
