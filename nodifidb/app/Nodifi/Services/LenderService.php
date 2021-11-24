<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class LenderService extends Service {

    protected $name = 'lender';
    protected $allowedActions = ['update'];
    
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';
    
    private const LENDERS = [
        "api-personal-society-one" => "SocietyOne",
        "api-personal-plenti" => "Plenti"
    ];
    
    private const LENDER_SERVICES = [
        'personal' => 'Personal'
    ];
    
    // NOT IN USED
    protected function runService() {
        return false;
    }
    
    public function runQuote(){
        
        $data = $this->data();
        $application = $data['record'];
        $loanType = $data['loan-type'];
        $lenderKey = $data['lender-key'];
        
        if ( !isset(self::LENDERS[$lenderKey]) ) return false;
        
        $lenderServiceFolder =  self::LENDERS_PATH . self::LENDERS[$lenderKey];
        
        if ( !isset(self::LENDER_SERVICES[$loanType]) ) return false;
        
        $lenderServiceClass = $lenderServiceFolder . "\\" . self::LENDER_SERVICES[$loanType];
       
        if ( !class_exists($lenderServiceClass) ) return false;
        
        $lenderService = new $lenderServiceClass($application);

        return $lenderService->run();
        
    }
    
}