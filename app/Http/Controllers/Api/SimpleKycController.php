<?php

namespace App\Http\Controllers\Api;

use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SimpleKycController
{
    public function __invoke(Request $request, Client $simpleKycClient)
    {
        try {
            return collect(
                $simpleKycClient->search($request->input('searchTerm'))->data->matches
            )->map->toArray();
        } catch (SimpleKycClientException|LoginFailedException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}
