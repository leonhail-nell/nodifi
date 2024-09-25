<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Abr;

use App\Nodifi\Abr\AbrClient;
use App\Nodifi\Abr\Exceptions\AbrClientException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SearchAbnController
{
    public function __invoke(Request $request, AbrClient $client)
    {
        try {
            return $client->searchByAbn($request->input('searchTerm'))->results;
        } catch (AbrClientException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}
