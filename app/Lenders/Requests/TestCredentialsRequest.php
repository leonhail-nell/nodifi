<?php

declare(strict_types=1);

namespace App\Lenders\Requests;

use App\Lenders\Credentials\Credentials;
use Illuminate\Log\Logger;
use Illuminate\Support\Facades\Log;
use Saloon\Contracts\PendingRequest;
use Saloon\Contracts\Response;
use Saloon\Http\Request;
use Saloon\Traits\Request\HasConnector;

abstract class TestCredentialsRequest extends Request
{
    use HasConnector;

    public function __construct(protected Credentials $credentials)
    {
    }

    public function boot(PendingRequest $pendingRequest): void
    {
        $pendingRequest->middleware()->onResponse(function (Response $response) use ($pendingRequest) {
            Log::when($response->failed(), function (Logger $logger) use ($pendingRequest, $response) {
                $logger->warning('Unable to validate lender credentials for `{connector}`', [
                    'connector' => $pendingRequest->getConnector()::class,
                    'response' => [
                        'status' => $response->status(),
                        'body' => $response->body(),
                        'headers' => $response->headers()->all(),
                    ],
                ]);
            });
        });
    }
}
