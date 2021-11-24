<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Nodifi\Service;
use Exception;
use Illuminate\Http\Request;

use Str;

class LenderServicesController extends Controller
{
    private const LENDER_SERVICES_PATH = 'App\Nodifi\Services\\';
    
    private const LENDER_SERVICES = [
        "api-personal-society-one" => "SocietyOne",
        "api-personal-plenti" => "Plenti"
    ];

    public function run($lender, $application)
    {
        $results = [];
        
        if ( !isset(self::LENDER_SERVICES[$lender]) ) return false;
        
        $lenderService = self::LENDER_SERVICES[$lender];
        
        $lenderServiceName = $lenderService."Service";
        $lenderServiceClass = self::LENDER_SERVICES_PATH . $lenderServiceName;
        
        if ( !class_exists($lenderServiceClass) ) return false;
        
        $lenderService = new $lenderServiceClass([
            'record'   => $application,
        ]);
        
        $lenderServiceRes = $lenderService->runQuote();
        
        if($lenderServiceRes)
            $results[$lender] = $lenderServiceRes;
        
        return $results;
        
    }
}