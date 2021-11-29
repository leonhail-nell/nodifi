<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

use File;

class LenderService extends Service {

    protected $name = 'lender';
    protected $allowedActions = ['update'];
    
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';
    
    private const LENDER_SERVICES = [
        'personal' => 'Quote\Personal'
    ];
    
    // NOT IN USED
    protected function runService() {
        return false;
    }
    
    public function runQuote(){
        
        $data = $this->data();
        $application = $data['record'];
        $loanType = $data['loan-type'];
        $lenderName = str_replace(" ","",$data['lender-name']);
        
        $lenderServiceFolder =  self::LENDERS_PATH . $lenderName;
        
        // if( !is_dir(base_path($lenderServiceFolder)) ) return false;
        
        if ( !isset(self::LENDER_SERVICES[$loanType]) ) return false;
        
        $lenderServiceClass = $lenderServiceFolder . "\\" . self::LENDER_SERVICES[$loanType];
       
        if ( !class_exists($lenderServiceClass) ) return false;
        
        $lenderService = new $lenderServiceClass($application);

        return $lenderService->run();
        
    }
    
}