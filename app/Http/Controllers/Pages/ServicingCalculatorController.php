<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class ServicingCalculatorController
{
    public function index(Request $request)
    {
        return Inertia::render('ServicingCalculatorPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('react-wrapper')->accessToken,
            'lenders' => Session::get('lenderResults') ?: [],
        ]);
    }
}
