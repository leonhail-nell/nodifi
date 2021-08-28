<?php
namespace App\Nodifi\MakeFile\pdf;

use App\Http\Controllers\GeneratePDFController;

use App\Models\Application\Application;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Traits\AppPDF;
use Illuminate\Support\Facades\Log;

class ApplicationPdf
{
   use AppPDF;

   public static function pdf($id)
   {

      $application = Application::find($id);
      
      $assets = $application->assets;
      $liabilities = $application->liabilities;
      $expenses = $application->expenses;

      list($pdfData['Assets']) = self::getAssetLiabilities($assets, 'Asset', 'liabilities', $liabilities);
      list($pdfData['Liabilities'], $pdfData['Combined Liabilities']) = self::getAssetLiabilities($liabilities, 'Liability', 'assets', $assets);
      $pdfData['General Expenses'] = self::getExpenses($expenses);
      
      return [
         'status' => 200,
         'data'   => $pdfData
      ];

   }
}
