<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Service;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use GuzzleHttp\Client;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SalesforceAccountProvisionService extends Service {

    protected $name = 'salesforce-account-provision';
    // protected $allowedActions = ['get'];

    protected function runService() {
        
        $user = Auth::user();
        
        if (!$user->canRead('all', 'users')) {
            abort(403, "Forbidden Access");
        } 
        
        $data = $this->data();
        $payload = ProxyHelpers::standardPayload($data['data']);
        
        dd($payload);

        // $response = $this->calAPI();

        // $this->responseData   = $response['data'];
        // $this->responseStatus = $response['status'];
    }
    
    

}