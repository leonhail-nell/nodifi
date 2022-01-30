<?php

namespace App\Nodifi\MakeFile\pdf;

use App\Http\Controllers\GeneratePDFController;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Application;
use App\Traits\AppPDF;
use Illuminate\Support\Facades\Log;
use URL;

class ApplicationPdf
{
    use AppPDF;

    public static function pdf($request)
    {
        $id = $request['application-id'];
        $file = $request['file'];

        $host = request()->getHost();
        $tenant = tenancy()->findByDomain($host);

        Log::info('Start Processing PDF For Application '.$id);

        $application = Application::find($id);

        // * check if application is existing
        if (is_null($application)) {
            abort(400, 'Unable to generate application PDF. Application record does not exist');
        }

        $parts = $application->parts;
        $loan = $application->loan;
        $loanType = Helpers::getKindName('Loan', $loan->kind->id);

        $primaryApplicant = self::getPrimaryApplicant($application);

        $pdfData['Finance Application'] = 'Application ID: '.sprintf('%08d', $application->id).' - '.$primaryApplicant;

        $pdfData['Loan Requirements'] = self::getLoanData($application);

        $pdfData['Purchases'] = self::getPurchasesData($application);

        $pdfData['Application References'] = self::getReferencesData($application);

        $roles = self::getRoles($application);

        if (count($roles) > 0) {
            if ($loanType != 'Individual') {
                $pdfData['Business Structure'] = self::getBusinessStructure($parts);
            }

            // * Get details per role

            foreach ($roles as $key => $role) {
                $className = get_class($role);
                $baseClass = class_basename($className);

                if ($baseClass == 'Person') {
                    if (is_null($role->first_name) && is_null($role->last_name)) {
                        abort(400, 'First name and last name are required.');
                    }
                } else {
                    if (is_null($role->business_legal_name)) {
                        abort(400, 'Business legal name is required.');
                    }
                }

                $parentPart = $role->parentParts->first();

                // * Check if role has related parent parts

                if ($parentPart) {
                    $kind = $parentPart->kind->id;
                    $roleType = Helpers::getKindName('Part', $kind);
                    $roleName = ($baseClass == 'Person') ? $role->first_name.' '.$role->last_name : $role->business_legal_name;

                    if ($baseClass == 'Person') {
                        $pdfData['Key People'][] = $roleType.' - '.$role->first_name.' '.$role->last_name;
                    }

                    $pdfData['Applicants'][][$roleName] = self::getRoleData($role, $roleName, $application, $loanType);
                }
            }

            // * Combination pdf data

            $assets = $application->assets;
            $liabilities = $application->liabilities;
            $expenses = $application->expenses();
            $general_expenses = $expenses->doesntHave('liabilities')->get();

            [$pdfData['Assets'], $pdfData['Assets']['Combined Asset Value']] = self::getAssets($assets);

            [$pdfData['Liabilities'], $pdfData['Liabilities']['Combined Amount Owing']] = self::getLiabilities($liabilities);

            [$pdfData['General Household Expenses']['Data'], $pdfData['General Household Expenses']['Combined General Monthly Expenses']] = self::getExpenses($general_expenses);

            //* Generate pdf data in test mode

            if (array_key_exists('test-mode', $request) && $request['test-mode'] == 1) {
                return [
               'status' => 200,
               'data'   => $pdfData,
            ];
            }

            $fileName = "$file.pdf";
            $blade = "pdf.$file";
            $filePath = 'tenant/'.$tenant->id.'/files/'.$file."/$application->guid/".$fileName;

            GeneratePDFController::generatePDF($filePath, $blade, $pdfData, $application);

            return [
            'status' => 200,
            'data'   => [
               'file-url' => URL::to('/'.$filePath),
            ],
        ];
        } else {
            abort(400, 'Roles are required.');
        }
    }
}
