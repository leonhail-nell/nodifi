<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

class LenderSubmitService extends Service {

    protected $name = 'lender-submit';
    protected $allowedActions = ['update'];
    
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';
    
    protected function runService() {

        $data = request()->input();

        if (!isset($data['data']['lenders'])) abort("400", "No Lenders Attribute");

        $lenderSelected = $data['data']['lenders']['name'];

        list($lenderLogo, $lenderName, $assetType) = config('lenders.' .$lenderSelected);

        $lenderServiceFolder =  self::LENDERS_PATH . $lenderName;

        $lenderServiceClass = $lenderServiceFolder . "\\Application\\" . $assetType;

        if (!class_exists($lenderServiceClass)) return false;

        $request = $this->data();
        $application = $request['record'];

        $lenderService = new $lenderServiceClass($application);

        return $lenderService->run();
    }
    
}