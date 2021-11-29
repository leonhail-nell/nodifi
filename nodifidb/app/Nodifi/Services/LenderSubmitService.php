<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;

use File;

class LenderSubmitService extends Service {

    protected $name = 'lender-submit';
    protected $allowedActions = ['update'];
    
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';
    
    protected function runService() {

        $data = request()->input();

        if (!isset($data['data']['lenders'])) abort("400", "No Lender");

        $lenderSelected = $data['data']['lenders']['name'];

        list($lenderLogo, $lenderName, $assetType) = config('lenders.api-asset.' .$lenderSelected);

        $lenderServiceFolder =  self::LENDERS_PATH . $lenderName;

        $lenderServiceClass = $lenderServiceFolder . "\\Application\\" . $assetType;

        if (!class_exists($lenderServiceClass)) return false;

        $request = $this->data();
        $application = $request['record'];

        $lenderService = new $lenderServiceClass($application);

        return $lenderService->run();
    }

    private function validateRequest()
    {

        $requiredFields = self::REQUIRED_FIELDS;

        foreach ($requiredFields as $field) {

            if (!isset($this->data[$field])) {

                abort(400, "Lender data insufficient. (Missing required parameter: $field)");
            }
        }
    }
    
}