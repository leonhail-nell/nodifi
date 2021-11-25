<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Nodifi\Service;
use Illuminate\Http\Request;

use Str;
use Illuminate\Support\Facades\Log;

class LenderServicesController extends Controller
{
    private const LENDER_SERVICES_PATH = 'App\Nodifi\Services\\';
    
    public function run($lenderKey, $application)
    {
        $results = [];
        
        $lenderServiceClass = self::LENDER_SERVICES_PATH . "LenderService";
        
        if ( !class_exists($lenderServiceClass) ) return false;
        
        $loanType = (strpos($lenderKey, 'personal') !== false) ? 'personal' : 'asset';
        
        $lenders = array_reduce(config('lenders'), 'array_merge', array());
        list($lenderLogo,$lenderName) = $lenders[$lenderKey]; 
        
        $lenderService = new $lenderServiceClass([
            'record'      => $application,
            'loan-type'   => $loanType,
            'lender-name' => $lenderName
        ]);
        
        $lenderServiceRes = $lenderService->runQuote();
        
        if($lenderServiceRes)
            $results[$lenderKey] = $lenderServiceRes;
        
        return $results;
        
    }
}