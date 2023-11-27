<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Nodifi\Abr\AbrClient;
use App\Nodifi\Abr\Exceptions\AbrClientException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AbrSearchController
{
    public function __invoke(Request $request, AbrClient $client, string $type = 'name')
    {
        try {
            $method = match ($type) {
                'abn' => 'searchByAbn',
                'acn' => 'searchByAcn',
                default => 'searchByName',
            };

            return $client->{$method}($request->input('searchTerm'))->results;
        } catch (AbrClientException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}
