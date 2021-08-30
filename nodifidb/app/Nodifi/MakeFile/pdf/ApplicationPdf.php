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
      Log::info('Start Processing PDF For Application ' . $id);

      $application = Application::find($id);
      $parts = $application->parts;
      $loan = $application->loan;
      $loanType = Helpers::getKindName('Loan', $loan->kind->id);
      $calculation = $application->calculation;

      $primaryApplicant = self::getPrimnaryApplicant($calculation);

      $pdfData['Finance Application'] = 'Application ID: ' . '#000' . $application->id . ' - ' .  $primaryApplicant;

      $pdfData['Loan Requirements'] = []; //* TODO

      $pdfData['Purchases'] = []; //* TODO

      $pdfData['Application References'] = []; //* TODO

      $roles = self::getRoles($application);

      $businessArr = self::getBusinessStructure($parts);

      return [
         'status' => 200,
         'data'   => $businessArr
      ];

      dd($businessArr);

      // * Get details per role

      foreach ($roles as $key => $role) {

         $parentPart = $role->parentParts->first();

         // * Check if role has related parent parts

         if ($parentPart) {

            $kind = $parentPart->kind->id;
            $className = get_class($role);
            $baseClass = class_basename($className);
            $roleType = Helpers::getKindName('Part', $kind);
            $roleName = ($baseClass == 'Person') ? $role->first_name . ' ' . $role->last_name : $role->business_name;

            if ($loanType == 'Individual') {
               $pdfData['Key People'][] = $roleType . ' ' .$role->first_name . ' '. $role->last_name;
            }else{
               $pdfData['Business Structure'] = []; //* TODO
            }

            $pdfData['Applicants'][$roleName]['Role Type'] = $roleType;

            //* add other details here, please create methods inside the trait
            $pdfData['Applicants'][$roleName]['Detailed Informnation'] = []; //* TODO

            $pdfData['Applicants'][$roleName]['Address History'] = []; //* TODO

            $pdfData['Applicants'][$roleName]['Incomes'] = self::getIncomes($role, $roleName);
            
         }

      }

      // * Combination pdf data
      
      $assets = $application->assets;
      $liabilities = $application->liabilities;
      $expenses = $application->expenses;

      list($pdfData['Assets']['Data'], $pdfData['Assets']['Combined Asset Value']) = self::getAssetLiabilities($assets, 'Asset', 'liabilities', $liabilities);

      list($pdfData['Liabilities']['Data'], $pdfData['Liabilities']['Combined Liabilities']) = self::getAssetLiabilities($liabilities, 'Liability', 'assets', $assets);

      list($pdfData['General Expenses']['Data'], $pdfData['General Expenses']['Combined Monthly Payment']) = self::getExpenses($expenses);
      
      // * Temporary return the data
      return [
         'status' => 200,
         'data'   => $pdfData
      ];

   }
}
