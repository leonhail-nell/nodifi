<?php

declare(strict_types=1);

use App\ExternalApi\Http\Controllers\ShowApplicationController;
use App\ExternalApi\Http\Requests\ClientTokenRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ExternalApi');

describe('External API endpoints', function () {
    it('requires client token request', function (string $controller, string $method) {
        expect($controller)->toUseFormRequest($method, ClientTokenRequest::class);
    })->with([
        'Show application' => [ShowApplicationController::class, '__invoke'],
    ]);
});
