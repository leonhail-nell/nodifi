<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application\Lender;
use App\Models\Application\Application;
use App\Jobs\LenderSubmitApplication as LenderSubmitApplicationJob;

class LenderApiController extends Controller
{
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';
    
    protected string $lenderSlug;
    
    protected Application $application;
    
    protected string $class;

    public function __construct(string $lenderSlug, Application $application, string $class = 'RunQuote')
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

        if ($this->class == 'SubmitApplication') {
            dispatch(new LenderSubmitApplicationJob($this->application, $this->lenderSlug, $lenderClass));
            return;
        }
        
        $lender = new $lenderClass($this->application, $this->lenderSlug);
        $lenderRes = $lender->run();

        if ($lenderRes) {
            $results[$this->lenderSlug] = $lenderRes;
        }

        return $results;
    }
}
