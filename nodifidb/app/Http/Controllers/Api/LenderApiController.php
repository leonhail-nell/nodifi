<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class LenderApiController extends Controller
{
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';

    public function run($lenderKey, $application)
    {
        $results = [];

        $lenders = config('lenders');
        [$lenderLogo, $lenderName, $loanType] = $lenders[$lenderKey];

        $lenderClass = self::LENDERS_PATH.str_replace(' ', '', $lenderName).'\Quote\\'.$loanType;

        if (! class_exists($lenderClass)) {
            return false;
        }

        $lender = new $lenderClass($application);

        $lenderRes = $lender->run();

        if ($lenderRes) {
            $results[$lenderKey] = $lenderRes;
        }

        return $results;
    }
}
