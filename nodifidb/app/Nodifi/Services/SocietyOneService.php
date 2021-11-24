<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class SocietyOneService extends Service {

    protected $name = 'society-one';
    protected $allowedActions = ['update'];
    
    private const SOCIETYONE_SERVICES_PATH = 'App\Nodifi\Lenders\SocietyOne\\';
    
    private const SOCIETYONE_SERVICES = [
        'personal' => 'Personal'
    ];

    // NOT IN USED
    protected function runService() {  
        return false;
    }
    
    public function runQuote($loanType){
        
        $data = $this->data();
        $application = $data['record'];
        
        if ( !isset(self::SOCIETYONE_SERVICES[$loanType]) ) return false;
        
        $societyOneServiceClassName =  self::SOCIETYONE_SERVICES[$loanType];
        $societyOneServiceClass = self::SOCIETYONE_SERVICES_PATH . $societyOneServiceClassName;
        
        if ( !class_exists($societyOneServiceClass) ) return false;
        
        $societyOneService = new $societyOneServiceClass($application);

        return $societyOneService->run();
        
    }
   
}