<?php

namespace App\Http\Controllers\Api;

use App\Models\Application\LenderQuoteAlgorithm;
use App\Http\Controllers\Controller;

class LenderApiController extends Controller
{
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';

    public function __construct($lenderSlug, $application, $class = 'RunQuote')
    {
        $this->lenderSlug = $lenderSlug;
        $this->application = $application;
        $this->class = $class;
    }

    public function run()
    {
        $results = [];

        $lenderName = $this->getLenderName($this->lenderSlug);

        $lenderClass = self::LENDERS_PATH.str_replace(' ', '', $lenderName).'\\'.$this->class;

        if (! class_exists($lenderClass)) {
            return false;
        }

        $lender = new $lenderClass($this->application, $this->lenderSlug);

        $lenderRes = $lender->run();

        if ($lenderRes) {
            $results[$this->lenderSlug] = $lenderRes;
        }

        return $results;
    }
    
    private function getLenderName($lenderSlug)
    {
        $lenderQuoteAlgo = LenderQuoteAlgorithm::where('slug',$lenderSlug)->first();
        return $lenderQuoteAlgo->lender->name;
    }
}
