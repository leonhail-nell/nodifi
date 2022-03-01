<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class LenderApiController extends Controller
{
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';

    public function __construct($lenderKey, $application, $class = 'RunQuote')
    {
        $this->lenderKey = $lenderKey;
        $this->application = $application;
        $this->class = $class;
    }

    public function run()
    {
        $results = [];

        [$logo, $lenderName, $class] = config('lenders.'.$this->lenderKey);

        $lenderClass = self::LENDERS_PATH.str_replace(' ', '', $lenderName).'\\'.$this->class;

        if (! class_exists($lenderClass)) {
            return false;
        }

        $lender = new $lenderClass($this->application, $this->lenderKey);

        $lenderRes = $lender->run();

        if ($lenderRes) {
            $results[$this->lenderKey] = $lenderRes;
        }

        return $results;
    }
}
