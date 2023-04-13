<?php

namespace App\Http\Controllers\Api;

use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Http\Request;

class SimpleKycController
{
    public function __invoke(Request $request, Client $simpleKycClient)
    {
        return collect($simpleKycClient->search($request->input('searchTerm'))->data->matches)
            ->map->toArray();
    }
}
