<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\BidPDF;

// use App\Http\Controllers\SalesforceDataController;

class BidPDFController extends Controller
{
   use BidPDF;
   
   public static function generatePDF($application)
   {
      
      $host = request()->getHost();
      $tenant = tenancy()->findByDomain($host);
      $domain = $tenant->domains[0];
      $bid = $application->bid()->first();
      
      // dd($domain);
        
       // page 2
       $pdfData['your_broker'] = self::getYourBroker($application);
        
       // page 3
       $pdfData['your_goals'] = self::getYourGoals($application);
       
       // page 5
       $pdfData['selected_product'] = self::getSelectedProduct($application,'Primary');
       $pdfData['rationale_recommendation'] = self::getRationaleRecommendation($application);
       $pdfData['alternative'] = self::getSelectedProduct($application,'Alternative');
       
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
       
      //  dd($pdfData);
       
       $bid->file_url = "$domain/files/bids/$application->guid/bid.pdf";
       $bid->save();
       
       
      // PDF Generation
       
    //    $applicant_firstname = $pdfData['applicants'][0]['firstname'];
    //    $applicant_lastname = $pdfData['applicants'][0]['lastname'];
       
    //    $filename = "GamePlan-".$applicant_firstname." ".$applicant_lastname."-".date('M-d-Y').".pdf";
    //    $filepath = storage_path() . "/app/bid/" . $request->route('guid') . "/".$filename;
       
    //    if (file_exists($filepath)) {
    //        unlink ($filepath);
    //    }
       
    //    // return view('pdf.app-pdf', compact('pdfData')); //for dev purpose
       
    //    $pdf = PDF::loadView('pdf.app-pdf', compact('pdfData'));
    //    // return $pdf->setPaper('a4')->stream("test.pdf"); //for testing purpose

    //    $pdf->setPaper('a4');
    //    $pdf->setOption('margin-left', 0)
    //        ->setOption('margin-right', 0)
    //        ->setOption('margin-top', 0)
    //        ->setOption('margin-bottom', 0)
    //        ->setOption('dpi', 96)
    //        ->setOption('disable-smart-shrinking', true)
    //        ->setOption('zoom', env('WKHTML_TO_PDF_ZOOM', 1));
    //    $pdf->save($filepath);
 
   }
}
