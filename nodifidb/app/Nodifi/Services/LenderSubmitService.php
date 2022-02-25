<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\LenderApiController;
use App\Nodifi\Service;

class LenderSubmitService extends Service
{
    protected $name = 'lender-submit';
    protected $allowedActions = ['update'];

    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';

    protected function runService()
    {
        $data = $this->meta();

        if (! isset($data['lenders'])) {
            abort('400', 'No Lenders Attribute');
        }

        $lenderKey = $data['lenders']['name'];

        $request = $this->data();
        $application = $request['record'];

        [$logo, $lenderName, $class] = config('lenders.'.$lenderKey);

        $lenderApiClass = new LenderApiController($lenderKey, $application, $class);
        $lenderApiClass->run();

    }
}
