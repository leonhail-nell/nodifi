<?php

namespace App\Nodifi\Lenders\Plenti\Quote;

use App\Nodifi\Lenders\Plenti\BaseApi;

use Illuminate\Support\Facades\Log;

class Asset extends BaseApi
{
    protected function runLender()
    {
        $application = $this->data();
        
        $partnerId = config('services.' . $this->name . '.partner-asset-id');

        $request = $this->setRequest('asset');
        
        // $lenderSub = $application->lenderSubs()->get();
        // dd($lenderSub);
        
        $plentiApplicationId = 'e2ba19c7-4c45-40c4-9173-6af75e4d849d';
        $endpoint = config('services.' . $this->name . '.get-rate.url') . '/' . $plentiApplicationId .'/quote';
        
        $results = $this->get($request, $endpoint);
            
        if(!isset($results['code'])){
            $this->formatQuoteResponse($results);
        
            if(empty($this->quoteResponse['actual-payment'])){
                Log::debug("Application ID: ".$application->id." | Plenti is not quotable.");
                return false;
            } 
        } else {
            $this->quoteResponse['status'] = $results;
        }
        
        // dd($this->quoteResponse);
        
        return $this->quoteResponse;
    }
}