<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\ServicingCalculator\CalculateServiceability;
use App\Http\Requests\LoanServiceabilityRequest;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class ServicingCalculatorController
{
    public function index()
    {
        return Inertia::render('ServicingCalculatorPage', [
            'lenders' => Session::get('lenderResults') ?: [],
        ]);
    }

    public function calculate(LoanServiceabilityRequest $request, CalculateServiceability $calculator)
    {
        return back()->with('lenderResults', $calculator($request));
    }
}
