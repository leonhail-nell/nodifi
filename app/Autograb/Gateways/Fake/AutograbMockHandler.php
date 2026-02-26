<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake;

use App\Autograb\Autograb;
use App\Autograb\Gateways\Fake\Responses\UnhandledRequestResponse;
use App\Gateways\Contracts\MockHandlerInterface;
use Saloon\Http\Faking\FakeResponse;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\PendingRequest;

class AutograbMockHandler implements MockHandlerInterface
{
    public function __construct(
        private AutograbResponseRegistry $registry,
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
        return $request->getConnector() instanceof Autograb;
    }
}
