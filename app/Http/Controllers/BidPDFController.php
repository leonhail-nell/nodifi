<?php

namespace App\Http\Controllers;

use App\Documents\Actions\BuildBestInterestDutyDocument;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Application;
use App\Models\Salesforce\CreditAuthorityType;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\Traits\BidPDF;
use Feature;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use PDF;
use RuntimeException;

class BidPDFController extends Controller
{
    use BidPDF;
    use GeneratesPdfUrl;

    private static ?array $bestInterestDutyDocument = null;

    public static function generatePDF($application)
    {
        $tenantName = str_replace(' ', '', strtolower(getCurrentTenant()));
        $bid = $application->bid()->first();

        // page 2
        $pdfData['your_broker'] = self::getFromExternal('your_broker', $application);

        // page 3
        $pdfData['your_goals'] = self::getYourGoals($application);

        // page 5
        $pdfData['selected_product'] = self::getFromExternal('selected_product', $application);
        $pdfData['rationale_recommendation'] = self::getRationaleRecommendation($application);
        $pdfData['alternative'] = self::getFromExternal('alternative', $application);

        // page 7
        $pdfData['loan_preferences'] = self::getLoanPreferences($application);

        // page 8
        $pdfData['full_transparency_p1'] = self::getFromExternal('full_transparency_p1', $application);

        // page 10
        $pdfData['full_transparency_p2'] = self::getFullTransparencyP2($application);

        // page 12
        $pdfData['how_we_calculated'] = self::getHowWeCalculated($application);

        // page 16
        $pdfData['applicants'] = self::getApplicants($application);

        // page 17 - 18
        $pdfData['borrower_summary'] = self::getBorrowerSummary($application);

        // page 19
        $pdfData['living_expenses'] = self::getLivingExpenses($application);
        $pdfData['all_expenses'] = self::getAllExpenses($application);
        $pdfData['incomes'] = self::getIncomes($application);
        $pdfData['assets'] = self::getAssets($application);
        $pdfData['liabilities'] = self::getLiabilities($application);

        $pdfData['broker'] = self::getFromExternal('broker', $application);
        $pdfData['loan_product'] = self::getLoanProductName($application);

        abort_if(self::creditRepresentativeHasNoLicensee($pdfData['broker']['licensee'] ?? [], $pdfData['broker']['creditType']), Response::HTTP_UNPROCESSABLE_ENTITY, 'No licensee configured for Broker');

        //    dd($pdfData); // for checking the data

        // PDF Generation

        $applicant_firstname = $pdfData['applicants']['borrower'][0]['firstname'];
        $applicant_lastname = $pdfData['applicants']['borrower'][0]['lastname'];

        //  $filepath = storage_path() . "/app/bid/" . $request->route('guid') . "/".$filename;
        $filepath = "files/bids/{$application->guid}/{$bid->bidFilename}";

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
            ->setOption('enable-local-file-access', true)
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

    private static function getFromExternal(string $data, Application $application): array
    {
        return Feature::for($application->loan_writer)->active(DocumentDataViaMyCRM::class)
            ? self::getFromNodifi($data, $application)
            : self::getFromSalesforce($data, $application);
    }

    private static function getFromSalesforce(string $data, Application $application): array
    {
        return match ($data) {
            'your_broker' => self::getYourBroker($application),
            'full_transparency_p1' => self::getFullTransparencyP1($application),
            'broker' => self::getBrokerDetails($application),
            'selected_product' => self::getSelectedProduct($application, 'Primary'),
            'alternative' => self::getSelectedProduct($application, 'Alternative'),
            default => throw new RuntimeException("Unable to resolve data from Salesforce for `{$data}`")
        };
    }

    private static function getFromNodifi(string $data, Application $application): array
    {
        if (is_null(self::$bestInterestDutyDocument)) {
            // New-ed up because of the way this method `generatePDF` is called
            self::$bestInterestDutyDocument = app(BuildBestInterestDutyDocument::class)($application)->data();
        }

        return match ($data) {
            'your_broker' => self::$bestInterestDutyDocument['your_broker'],
            'full_transparency_p1' => self::$bestInterestDutyDocument['full_transparency_p1'],
            'broker' => self::$bestInterestDutyDocument['broker'],
            'selected_product' => self::$bestInterestDutyDocument['selected_product'],
            'alternative' => self::$bestInterestDutyDocument['alternative'],
            default => throw new RuntimeException("Unable to resolve data from Nodifi for `{$data}`")
        };
    }
}
