<?php

namespace App\Nodifi\MakeFile\pdf;

use App\Http\Controllers\GeneratePDFController;
use App\Models\Application\QuoteSetting;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\Traits\AppPDF;
use Illuminate\Support\Facades\Date;

class QuotePdf
{
    use AppPDF;
    use GeneratesPdfUrl;

    public static function pdf($request)
    {
        $id = $request['quote-setting-id'];
        $file = $request['file'];
        $selectedLenders = $request['selected-lenders'];

        /** @var \App\Models\Application\QuoteSetting */
        $qs = QuoteSetting::findOrFail($id);

        // * get the quote result
        if (is_null($qs->quote)) {
            abort(400, 'Unable to generate PDF. Quote record does not exist');
        }

        $quoteResult = ($qs->quote->results) ? self::sanitizeEmptyString(json_decode($qs->quote->results, true)) : ''; // @phpstan-ignore-line

        $quoteLenders = [];

        if ($quoteResult) {
            $quoteLenders = collect($quoteResult['lenders'])
                ->reject(function ($lender) use ($selectedLenders) {
                    return ! in_array($lender['name'], $selectedLenders);
                })->sortBy(function ($element) {
                    return $element['actual-payment']['monthly-payment'];
                });
        }

        $pdfData = [];
        $fields = self::getFields();
        $labels = array_keys($fields['Quote PDF']);
        $pdfData['Quote ID'] = '#000'.$qs->id.' - '.$qs->name;

        $val = null;

        foreach ($labels as $key => $lb) {
            foreach ($fields['Quote PDF'][$lb] as $key => $field) {
                switch ($field['type']) {
                    case 'date':
                        $val = ! blank(data_get($qs, $key)) ? self::formatDate(Date::parse(data_get($qs, $key))) : data_get($qs, $key);

                        break;

                    case 'money':
                        $val = self::formatMoney(data_get($qs, $key));

                        break;

                    default:
                        $val = data_get($qs, $key);

                        break;
                }

                // * Special Conditions
                if ($key == 'term_requested') {
                    $val = $val.' Months';
                }

                if ($key == 'loan_type') {
                    $val = str_replace('Secured', '', $qs->$key);
                }

                if ($key == 'payout_amount') {
                    $val = (($qs->deposit + $qs->trade_value) - $qs->$key);
                }

                if (in_array($key, ['abn_registered_term', 'gst_registered_term']) && $qs->loan_product == 'Consumer Asset') {
                    $val = null;
                }

                $pdfData[$lb][$field['label']] = $val;
            }
        }

        $pdfData['Product Comparison'] = $quoteLenders;

        if (array_key_exists('test-mode', $request) && $request['test-mode'] == 1) {
            return [
                'status' => 200,
                'data' => $pdfData,
            ];
        }

        $fileName = "{$file}.pdf";
        $blade = "pdf.{$file}";
        $filePath = "files/{$file}/{$qs->guid}/{$fileName}";

        GeneratePDFController::generatePDF($filePath, $blade, $pdfData, $qs);

        return [
            'status' => 200,
            'data' => [
                'file-url' => static::fileUrl($filePath),
            ],
        ];
    }
}
