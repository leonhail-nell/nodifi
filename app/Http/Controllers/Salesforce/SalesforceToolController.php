<?php

declare(strict_types=1);

namespace App\Http\Controllers\Salesforce;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SalesforceToolController extends Controller
{
    public function __construct(
        protected Request $request,
    ) {
    }

    public function __invoke(): RedirectResponse
    {
        return redirect()->route('inertia.tools', ['embed' => 'salesforce']);
    }
}
