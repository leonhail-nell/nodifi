<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application\Lender;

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

        if (blank($lenderName = Lender::fromQuoteAlgorithmSlug($this->lenderSlug)->name ?? null)) {
            return;
        }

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
}
