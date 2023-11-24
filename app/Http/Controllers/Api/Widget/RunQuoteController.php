<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Widget;

use App\Actions\Quotes\RunWidgetQuote;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Widget\RunQuoteRequest;

class RunQuoteController extends Controller
{
    public function __invoke(RunQuoteRequest $request, RunWidgetQuote $runQuote)
    {
        return $runQuote($request);
    }
}
