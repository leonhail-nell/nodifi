<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Abr;

use App\Enums\AuState;
use App\Nodifi\Abr\AbrClient;
use App\Nodifi\Abr\Data\SearchResult;
use App\Nodifi\Abr\Exceptions\AbrClientException;
use App\Nodifi\Abr\Requests\SearchNameRequest;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\LaravelData\PaginatedDataCollection;

class SearchByNameController
{
    public function __invoke(SearchNameRequest $request, AbrClient $client)
    {
        $searchTerm = $request->input('searchTerm');
        $activeAbn = $request->input('status') === 'Active' ? true : false;
        $state = $request->input('state') ? AuState::tryFrom($request->input('state')) : null;
        $postcode = $request->input('postcode') ?? '';

        try {
            $response = $client->searchByName(
                searchTerm: $searchTerm,
                activeAbn: $activeAbn,
                state: $state,
                postcode: $postcode
            );

            $slicedResults = collect($response->results)
                ->slice(($request->page()) * $request->rowsPerPage(), $request->rowsPerPage())
                ->values();

            return SearchResult::collect(new LengthAwarePaginator(
                $slicedResults,
                $response->numberOfRecords,
                $request->rowsPerPage(),
                $request->page() + 1,
            ), PaginatedDataCollection::class);
        } catch (AbrClientException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}
