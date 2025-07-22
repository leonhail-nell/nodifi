<?php

namespace App\Http\Controllers;

use App\Documents\Documents;
use App\Documents\DynamicDocument;
use Illuminate\Support\Facades\Storage;

class GeneratePDFController extends Controller
{
    // * Use this method to generate the pdf
    public static function generatePDF($filePath, $blade, $pdfData, $resource, $isSave = false)
    {
        if (Storage::exists($filePath)) {
            Storage::delete($filePath);
        }

        $paths = explode('/', $filePath);

        $generator = app(Documents::class);
        $document = new DynamicDocument($blade, array_pop($paths), compact('pdfData'));

        $generator->generatePdf($document)->save($filePath);

        if ($isSave) {
            // Only store a reference to the path, as a signed/temporary URL must be generated using this url as a path.
            $resource->file_url = $filePath;
            $resource->save();
        }
    }
}
