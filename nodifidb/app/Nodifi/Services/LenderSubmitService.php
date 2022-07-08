<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\LenderApiController;
use App\Nodifi\Service;

class LenderSubmitService extends Service
{
    protected $name = 'lender-submit';
    protected $allowedActions = ['update'];

    protected function runService()
    {
        $data = $this->meta();

        if (! isset($data['lenders'])) {
            abort('400', 'No Lenders Attribute');
        }

        $lenderSlug = $data['lenders']['name'];

        $request = $this->data();
        $application = $request['record'];

        $lenderApiClass = new LenderApiController($lenderSlug, $application, 'SubmitApplication');
        $lenderApiClass->run();

    }
}
