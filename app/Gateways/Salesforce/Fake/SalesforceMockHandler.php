<?php

declare(strict_types=1);

namespace App\Gateways\Salesforce\Fake;

use App\Gateways\Contracts\MockHandlerInterface;
use App\Gateways\Salesforce\Fake\Responses\UnhandledRequestResponse;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceOAuthLoginConnector;
use Saloon\Http\Faking\FakeResponse;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\PendingRequest;

class SalesforceMockHandler implements MockHandlerInterface
{
    public function __construct(
        private SalesforceResponseRegistry $registry,
    ) {}

    public function __invoke(PendingRequest $request): ?FakeResponse
    {
        if (! $this->shouldHandle($request)) {
            return null;
        }

        if (! $request->hasMockClient()) {
            $request->withMockClient(new MockClient());
        }

        $handler = $this->registry->findResponse($request) ?: app(UnhandledRequestResponse::class);

        $response = new FakeResponse(
            body: $handler->data(),
            status: $handler->status(),
            headers: $handler->headers()
        );

        $request->setFakeResponse($response);

        return $response;
    }

    public function shouldHandle(PendingRequest $request): bool
    {
        return $request->getConnector() instanceof SalesforceApiConnector
            || $request->getConnector() instanceof SalesforceOAuthLoginConnector;
    }
}
