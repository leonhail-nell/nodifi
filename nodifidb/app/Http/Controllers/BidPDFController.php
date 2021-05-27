<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\BidPDF;

use PDF;
use URL;

class BidPDFController extends Controller
{
   use BidPDF;
   
   public static function generatePDF($application)
   {
      
       $host = request()->getHost();
       $tenant = tenancy()->findByDomain($host);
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
       $pdfData['loan_product'] = self::getLoanProductName($application);
       
       // dd($pdfData); // for checking the data
       
      // PDF Generation
       
       $applicant_firstname = $pdfData['applicants']['borrower'][0]['firstname'];
       $applicant_lastname = $pdfData['applicants']['borrower'][0]['lastname'];
       
       $filename = "GamePlan-".$applicant_firstname." ".$applicant_lastname."-".date('M-d-Y').".pdf";
      //  $filepath = storage_path() . "/app/bid/" . $request->route('guid') . "/".$filename;
       $filepath = "tenant/".$tenant->id."/files/bids/".$application->guid."/".$filename;
       
       if (file_exists($filepath)) {
           unlink ($filepath);
       }
        
       $pdf = PDF::loadView('bid.app-pdf', compact('pdfData'));

       $pdf->setPaper('a4');
       $pdf->setOption('margin-left', 0)
           ->setOption('margin-right', 0)
           ->setOption('margin-top', 0)
           ->setOption('margin-bottom', 0)
           ->setOption('dpi', 96)
           ->setOption('disable-smart-shrinking', true)
           ->setOption('zoom', env('WKHTML_TO_PDF_ZOOM', 1));
       $pdf->save($filepath);
       
       $bid->file_url = URL::to('/'.$filepath);
       $bid->save();
 
   }
   
   public static function moveExpireFiles()
   {
        $host = request()->getHost();
        $tenant = tenancy()->findByDomain($host);
        
        $file_path = base_path("public\\tenant\\".$tenant->id."\\files\\bids");
        $expire_file_path = base_path("public\\tenant\\".$tenant->id."\\expired-files");
        
        self::recurseCopy($file_path,$expire_file_path,'bids');
        self::deleteFiles($file_path);
        
        echo "Files has been moved!";
        
   }
   
   
   public static function recurseCopy($src,$dst, $childFolder='') { 

        $dir = opendir($src);
        
        if(!file_exists($dst)) 
            mkdir($dst);
            
        file_put_contents($dst.'\\.htaccess',"Deny from all");
            
        if ($childFolder!='') {
            if(!file_exists($dst.'/'.$childFolder))
                mkdir($dst.'/'.$childFolder);
                
            while(false !== ( $file = readdir($dir)) ) { 
                if (( $file != '.' ) && ( $file != '..' )) { 
                    if ( is_dir($src . '/' . $file) ) { 
                        self::recurseCopy($src . '/' . $file,$dst.'/'.$childFolder . '/' . $file); 
                    } 
                    else { 
                        copy($src . '/' . $file, $dst.'/'.$childFolder . '/' . $file);
                    }  
                } 
            }
        }else{
            while(false !== ( $file = readdir($dir)) ) { 
                if (( $file != '.' ) && ( $file != '..' )) { 
                    if ( is_dir($src . '/' . $file) ) { 
                        self::recurseCopy($src . '/' . $file,$dst . '/' . $file); 
                    } 
                    else { 
                        copy($src . '/' . $file, $dst . '/' . $file); 
                    }  
                } 
            } 
        }
        
        closedir($dir); 
    }
    
    public static function deleteFiles($target) {
        if(is_dir($target)){
            $files = glob( $target . '*', GLOB_MARK ); //GLOB_MARK adds a slash to directories returned

            foreach( $files as $file ){
                self::deleteFiles( $file );      
            }
            if(file_exists($target))
                rmdir( $target );
        } elseif(is_file($target)) {
            unlink( $target );  
        }
    }
       
}
