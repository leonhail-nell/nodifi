<?php

namespace App\Http\Controllers;

use App\Models\Salesforce\CreditAuthorityType;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\Traits\BidPDF;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use PDF;

class BidPDFController extends Controller
{
    use BidPDF;
    use GeneratesPdfUrl;

    public static function generatePDF($application)
    {
        $tenantName = str_replace(' ', '', strtolower(getCurrentTenant()));
        $bid = $application->bid()->first();

        // page 2
        $pdfData['your_broker'] = self::getYourBroker($application);

        // page 3
        $pdfData['your_goals'] = self::getYourGoals($application);

        // page 5
        $pdfData['selected_product'] = self::getSelectedProduct($application, 'Primary');
        $pdfData['rationale_recommendation'] = self::getRationaleRecommendation($application);
        $pdfData['alternative'] = self::getSelectedProduct($application, 'Alternative');

        //page 7
        $pdfData['loan_preferences'] = self::getLoanPreferences($application);

        // page 8
        $pdfData['full_transparency_p1'] = self::getFullTransparencyP1($application);

        // page 10
        $pdfData['full_transparency_p2'] = self::getFullTransparencyP2($application);

        // page 12
        $pdfData['how_we_calculated'] = self::getHowWeCalculated($application);

        // page 16
        $pdfData['applicants'] = self::getApplicants($application);

        // page 17 - 18
        $pdfData['borrower_summary'] = self::getBorrowerSummary($application);

        // page 19
        $pdfData['expenses'] = self::getExpenses($application);
        $pdfData['incomes'] = self::getIncomes($application);
        $pdfData['assets'] = self::getAssets($application);
        $pdfData['liabilities'] = self::getLiabilities($application);

        $pdfData['broker'] = self::getBrokerDetails($application);
        $pdfData['loan_product'] = self::getLoanProductName($application);

        abort_if(self::creditRepresentativeHasNoLicensee($pdfData['broker']['licensee'], $pdfData['broker']['creditType']), Response::HTTP_UNPROCESSABLE_ENTITY, 'No licensee configured for Broker');

        //    dd($pdfData); // for checking the data

        // PDF Generation

        $applicant_firstname = $pdfData['applicants']['borrower'][0]['firstname'];
        $applicant_lastname = $pdfData['applicants']['borrower'][0]['lastname'];

        $filename = config("tenants.$tenantName.bid.document_name").'-'.$applicant_firstname.' '.$applicant_lastname.'-'.date('M-d-Y').'.pdf';
        //  $filepath = storage_path() . "/app/bid/" . $request->route('guid') . "/".$filename;
        $filepath = "files/bids/{$application->guid}/{$filename}";

        if (Storage::has($filepath)) {
            Storage::delete($filepath);
        }

        /** @var \Barryvdh\Snappy\PdfWrapper $pdf */
        $pdf = PDF::loadView('bid.app-pdf', compact('pdfData'));

        $pdf->setPaper('a4');
        $pdf->setOption('margin-left', 0)
            ->setOption('margin-right', 0)
            ->setOption('margin-top', 0)
            ->setOption('margin-bottom', 0)
            ->setOption('dpi', 96)
            ->setOption('disable-smart-shrinking', true)
            ->setOption('zoom', env('WKHTML_TO_PDF_ZOOM', 1));

        Storage::put($filepath, $pdf->output());

        // Only store a reference to the path, as a signed/temporary URL must be generated using this url as a path.
        $bid->file_url = $filepath;
        $bid->save();
    }

    private static function creditRepresentativeHasNoLicensee(?array $licensee, ?string $creditAuthorityType): bool
    {
        return empty($licensee) && ($creditAuthorityType === CreditAuthorityType::CreditRepresentitive);
    }
}
