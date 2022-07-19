<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PDF;

class GeneratePDFController extends Controller
{
    // * Use this method to generate the pdf
    public static function generatePDF($filePath, $blade, $pdfData, $resource, $isSave = false)
    {
        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

        /** @var \Barryvdh\Snappy\PdfWrapper $pdf */
        $pdf = PDF::loadView($blade, compact('pdfData'));

        $pdf->setPaper('a4');
        $pdf->setOption('margin-left', 0)
            ->setOption('margin-right', 0)
            ->setOption('margin-top', 0)
            ->setOption('margin-bottom', 0)
            ->setOption('dpi', 96)
            ->setOption('disable-smart-shrinking', true)
            ->setOption('zoom', env('WKHTML_TO_PDF_ZOOM', 1));

        Storage::put($filePath, $pdf->output());

        Log::info('PDF has been successfully generated', ['file_path' => $filePath]);

        if ($isSave) {
            // Only store a reference to the path, as a signed/temporary URL must be generated using this url as a path.
            $resource->file_url = $filePath;
            $resource->save();

            Log::info('PDF has been successfully saved. File Url => '.$resource->file_url);
        }
    }
}
