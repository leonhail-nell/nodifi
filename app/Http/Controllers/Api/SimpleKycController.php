<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Http\Request;

class SimpleKycController extends Controller
{
    public function search(Request $request, Client $simpleKycClient)
    {
        return collect($simpleKycClient->search($request->input('searchTerm'))->data->matches)
            ->map->toArray();
    }
}
