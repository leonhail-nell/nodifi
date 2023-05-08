<?php

namespace App\Http\Controllers;

use App\Box\Box;
use Illuminate\Http\JsonResponse;

class BoxController extends Controller
{
    public function __construct(private Box $box)
    {

    }

    public function token(): JsonResponse
    {
        return response()->json(['token' => $this->box->token()]);
    }
}
