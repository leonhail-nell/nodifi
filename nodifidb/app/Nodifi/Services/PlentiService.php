<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class PlentiService extends Service {

    protected $name = 'plenti';
    protected $allowedActions = ['update'];
    
    private const PLENTI_SERVICES_PATH = 'App\Nodifi\Lenders\Plenti\\';
    
    private const PLENTI_SERVICES = [
        'personal' => 'Personal'
    ];
    
    // NOT IN USED
    protected function runService() {
        return false;
    }
    
    public function runQuote($loanType){
        
        $data = $this->data();
        $application = $data['record'];
        
        if ( !isset(self::PLENTI_SERVICES[$loanType]) ) return false;
        
        $plentiServiceClassName =  self::PLENTI_SERVICES[$loanType];
        $plentiServiceClass = self::PLENTI_SERVICES_PATH . $plentiServiceClassName;
        
        if ( !class_exists($plentiServiceClass) ) return false;
        
        $plentiService = new $plentiServiceClass($application);

        return $plentiService->run();
        
    }
    
}