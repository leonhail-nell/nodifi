<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Nodifi\Service;
use Illuminate\Http\Request;

use Str;
use Illuminate\Support\Facades\Log;

class LenderApiController extends Controller
{
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';
    
    public function run($lenderKey, $application)
    {
        $results = [];
        
        $lenders = config('lenders');
        list($lenderLogo,$lenderName,$loanType) = $lenders[$lenderKey]; 
        
        $lenderClass = self::LENDERS_PATH . str_replace(" ","",$lenderName) . '\Quote\\' . $loanType;
        
        if ( !class_exists($lenderClass) ) return false;
        
        $lender = new $lenderClass($application);
        
        $lenderRes = $lender->run();
        
        if($lenderRes)
            $results[$lenderKey] = $lenderRes;
        
        return $results;
        
    }
}