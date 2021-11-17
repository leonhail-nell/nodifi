<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Nodifi\Service;
use Exception;
use Illuminate\Http\Request;

use Str;

class LendersServicesController extends Controller
{
    private const LENDER_SERVICES_PATH = 'App\Nodifi\Services\\';

    public function run($lenders, $application)
    {
        $results = [];
        foreach ($lenders as $name => $lender) {
            
            if($lender['include'] == "Yes"){
                $quoteServiceName = ucfirst(Str::camel($name))."Service";
                $quoteServiceClass = self::LENDER_SERVICES_PATH . $quoteServiceName;
                
                if ( !class_exists($quoteServiceClass) ) throw new Exception("$quoteServiceName does not exist. Please check the lender name in the settings.");
                
                $quoteService = new $quoteServiceClass([
                            'record'   => $application,
                        ]);
                
                $quoteServiceRes = $quoteService->runQuote();
                
                if($quoteServiceRes)
                    $results[$name] = $quoteServiceRes;
            
            }
            
        }
        
        return $results;
        
    }
}