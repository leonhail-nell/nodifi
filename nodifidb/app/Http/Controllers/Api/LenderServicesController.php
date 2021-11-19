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

    public function run($lender, $application)
    {
        $results = [];
        $quoteServiceName = ucfirst(Str::camel($lender))."Service";
        $quoteServiceClass = self::LENDER_SERVICES_PATH . $quoteServiceName;
        
        if ( !class_exists($quoteServiceClass) ) return false;
        
        $quoteService = new $quoteServiceClass([
                    'record'   => $application,
                ]);
        
        $quoteServiceRes = $quoteService->runQuote();
        
        if($quoteServiceRes)
            $results[$lender] = $quoteServiceRes;
        
        return $results;
        
    }
}