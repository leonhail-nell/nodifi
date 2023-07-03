<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DataTransferObjects\Kyc\SearchResult;
use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class KycSearchController
{
    public function __invoke(Request $request, Client $simpleKycClient)
    {
        try {
            return collect(
                collect($simpleKycClient->search($request->input('searchTerm'))->data->matches)
            )
                ->flatten(1)
                ->map(fn ($result) => SearchResult::fromProvider($result))
                ->unique('abn')
                ->unique('acn')
                ->values()
                ->map->toArray();
        } catch (SimpleKycClientException|LoginFailedException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}
