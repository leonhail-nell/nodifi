<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CreditPaperController extends Controller
{
    public function __invoke(Request $request)
    {
        return Inertia::render('CreditPapersPage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }
}
