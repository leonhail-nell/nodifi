<?php

namespace App\Nodifi\MakeFile\pdf;

use App\Nodifi\Service;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Controllers\GeneratePDFController;
use App\Models\Application\QuoteSetting;
use App\Traits\AppPDF;
use URL;

class QuotePdf
{
    use AppPDF;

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
            
            if (in_array($qr['name'], $selectedLenders)) {
                
                $quoteLenders[] = $qr;

            }

        }

        $pdfData = [];
        $fields = self::getFields();
        $labels = array_keys($fields['Quote PDF']);
        $pdfData['Quote ID'] = '#000' . $qs->id . ' - ' . $qs->name;

        $val = null;
        foreach ($labels as $key => $lb) {

            foreach ($fields['Quote PDF'][$lb] as $key => $field) {

                switch ($field['type']) {
                    case 'date':
                        $val = self::formatDate($qs->$key);
                        break;
                    case 'money':
                        $val = self::formatMoney($qs->$key);
                        break;
                    default:
                        $val = $qs->$key;
                        break;
                }

                // * Special Conditions
                if ($key == 'term_requested') {
                    $val = $val . ' Months';
                }

                if ($key == 'loan_type') {
                    $val = str_replace('Secured', '', $qs->$key);
                }

                if ($key == 'payout_amount') {
                   $val = (($qs->deposit + $qs->trade_value) - $qs->$key);
                }

                $pdfData[$lb][$field['label']] = $val;
            }
        }


        // $pdfData['Product Comparison'] = json_decode($quoteLenders, true);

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
