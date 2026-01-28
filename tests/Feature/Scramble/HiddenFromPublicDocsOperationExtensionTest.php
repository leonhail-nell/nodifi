<?php

declare(strict_types=1);

use App\Scramble\HiddenFromPublicDocsOperationExtension;
use Dedoc\Scramble\GeneratorConfig;
use Dedoc\Scramble\Infer;
use Dedoc\Scramble\Support\Generator\Operation;
use Dedoc\Scramble\Support\Generator\TypeTransformer;
use Dedoc\Scramble\Support\RouteInfo;
use Illuminate\Routing\Route;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('HiddenDocs');

describe(HiddenFromPublicDocsOperationExtension::class, function () {
    beforeEach(function () {
        // Mock required dependencies for OperationExtension (not used by our extension)
        $this->infer = Mockery::mock(Infer::class);
        $this->typeTransformer = Mockery::mock(TypeTransformer::class);
        $this->config = Mockery::mock(GeneratorConfig::class);
    });

    it('adds x-hidden-from-public-docs extension to hidden operations', function () {
        $extension = new HiddenFromPublicDocsOperationExtension(
            $this->infer,
            $this->typeTransformer,
            $this->config
        );

        // Create a route pointing to a hidden controller
        $route = new Route(['GET'], '/api/v2/beta/test', [
            'uses' => '\Tests\Fixtures\Scramble\HiddenController@index',
        ]);

        $routeInfo = new RouteInfo($route, 'get');
        $operation = new Operation('get');

        $extension->handle($operation, $routeInfo);

        $openApi = $operation->toArray();

        expect($openApi)->toHaveKey('x-hidden-from-public-docs', true);
    });

    it('adds x-hidden-group extension with group name', function () {
        $extension = new HiddenFromPublicDocsOperationExtension(
            $this->infer,
            $this->typeTransformer,
            $this->config
        );

        // Create a route pointing to a hidden controller
        $route = new Route(['GET'], '/api/v2/beta/test', [
            'uses' => '\Tests\Fixtures\Scramble\HiddenController@index',
        ]);

        $routeInfo = new RouteInfo($route, 'get');
        $operation = new Operation('get');

        $extension->handle($operation, $routeInfo);

        $openApi = $operation->toArray();

        expect($openApi)
            ->toHaveKey('x-hidden-from-public-docs', true)
            ->toHaveKey('x-hidden-group', 'Beta');
    });

    it('does not add extensions to public operations', function () {
        $extension = new HiddenFromPublicDocsOperationExtension(
            $this->infer,
            $this->typeTransformer,
            $this->config
        );

        // Create a route pointing to a public controller
        $route = new Route(['GET'], '/api/v2/public/test', [
            'uses' => '\Tests\Fixtures\Scramble\PublicController@index',
        ]);

        $routeInfo = new RouteInfo($route, 'get');
        $operation = new Operation('get');

        $extension->handle($operation, $routeInfo);

        $openApi = $operation->toArray();

        expect($openApi)
            ->not->toHaveKey('x-hidden-from-public-docs')
            ->not->toHaveKey('x-hidden-group');
    });
});
