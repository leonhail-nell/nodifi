<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Nodifi\Service;
use Illuminate\Http\Request;

class LenderServicesController extends Controller
{
    private const LENDER_SERVICES_PATH = 'App\Nodifi\Services\\';
    
    // private const LENDER_SERVICES = [
    //     "api-personal-society-one" => "SocietyOne",
    //     "api-personal-plenti" => "Plenti"
    // ];

    public function run($lenderKey, $application)
    {
        $results = [];
        
        $lenderServiceClass = self::LENDER_SERVICES_PATH . "LenderService";
        
        if ( !class_exists($lenderServiceClass) ) return false;
        
        $loanType = (strpos($lenderKey, 'personal') !== false) ? 'personal' : 'asset';
        
        $lenderService = new $lenderServiceClass([
            'record'   => $application,
            'loan-type'   => $loanType,
            'lender-key'   => $lenderKey
        ]);
        
        $lenderServiceRes = $lenderService->runQuote();
        
        if($lenderServiceRes)
            $results[$lenderKey] = $lenderServiceRes;
        
        return $results;
        
    }
}