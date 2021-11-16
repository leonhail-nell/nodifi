<?php

namespace App\Http\Controllers\Api\Proxies\Nodifi;

use App\Http\Controllers\Controller;
use App\Nodifi\Service;
use Exception;
use Illuminate\Http\Request;

use Str;

class QuoteServicesController extends Controller
{
    private const QUOTE_SERVICES_PATH = 'App\Nodifi\Services\\';

    public function run($lenders, $application)
    {
        
        foreach ($lenders as $name => $lender) {
            
            if($lender['include'] == "Yes"){
                $quoteServiceName = ucfirst(Str::camel($name))."Service";
                $quoteServiceClass = self::QUOTE_SERVICES_PATH . $quoteServiceName;
                
                if ( !class_exists($quoteServiceClass) ) throw new Exception("$quoteServiceName does not exist. Please check the lender name in the settings.");
                
                $quoteService = new $quoteServiceClass([
                            'record'   => $application,
                        ]);
                        
                return $quoteService->runQuote();
            
            }
            
        }
        
    }
}