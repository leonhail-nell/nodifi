<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\ClientApi\Scope;
use App\Enums\Platform;
use App\ExternalApi\Enums\ExternalApiScopes;
use App\Scramble\ExperimentalDocsDocumentTransformer;
use App\Scramble\HiddenFromPublicDocsOperationExtension;
use App\Webhooks\Services\WebhookDiscoveryService;
use App\Webhooks\Services\WebhookOpenApiFormatter;
use App\Webhooks\Services\WebhookSchemaExtractor;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Dedoc\Scramble\Support\Generator\SecuritySchemes\OAuthFlow;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class ScrambleServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(WebhookSchemaExtractor::class);
        $this->app->singleton(WebhookDiscoveryService::class);
        $this->app->singleton(WebhookOpenApiFormatter::class, function ($app) {
            return new WebhookOpenApiFormatter($app->make(WebhookSchemaExtractor::class));
        });

        config()->set('scramble.ui.title', match ($this->platform()) {
            Platform::Afx => 'Asset Finance Exchange',
            default => 'Nodifi'
        });

        config()->set('scramble.info.description', match ($this->platform()) {
            Platform::Afx => file_get_contents(resource_path('api_docs/afx.md')),
            default => file_get_contents(resource_path('api_docs/nodifi.md'))
        });

        config()->set('scramble.ui.logo', match ($this->platform()) {
            Platform::Afx => '/assets/img/favicon/afx-favicon.png',
            default => '/assets/img/favicon/apple-touch-icon.png',
        });

        parent::register();
    }

    public function boot(): void
    {
        $sharedRoutes = [
            'oauth/token',
            'api/webhooks',
        ];

        $platformRoutes = match ($this->platform()) {
            Platform::Afx => [
                'api/client/referrals',
            ],
            default => [
                // Keep these sorted alphabetically
                'api/client/documents/credit-guide',
                'api/client/documents/privacy-disclosure',
                'api/client/lixi/applications',
                'api/individuals',
                'api/organisations',
                'api/partners',
                'api/v2/client/leads',
            ]
        };

        $routes = array_merge($platformRoutes, $sharedRoutes);

        Scramble::configure()
            ->routes(function ($route) use ($routes) {
                return Str::startsWith($route->uri, $routes);
            })
            ->withOperationTransformers(HiddenFromPublicDocsOperationExtension::class)
            ->withDocumentTransformers(ExperimentalDocsDocumentTransformer::class)
            ->withDocumentTransformers(function (OpenApi $document) {
                $document->secure(
                    SecurityScheme::oauth2()
                        ->flow('clientCredentials', function (OAuthFlow $flow) {
                            $flow
                                ->tokenUrl(route('passport.token'))
                                ->refreshUrl(route('passport.token.refresh'));

                            foreach ([
                                ...Scope::cases(),
                                ...ExternalApiScopes::cases(),
                            ] as $scope) {
                                $flow->addScope($scope->value, $scope->description());
                            }
                        })
                );
                $document->secure(
                    SecurityScheme::http('bearer')
                );
            })->afterOpenApiGenerated(function ($openApi) {
                // Add webhooks to the OpenAPI document by modifying the toArray output
                // Since Scramble's OpenApi class doesn't have a webhooks property,
                // we need to use middleware to add it to the JSON response
                // This hook is kept for potential future use when Scramble adds webhook support
            });
    }

    private function platform(): Platform
    {
        if (Str::of(request()->url())->contains('exchange')) {
            return Platform::Afx;
        }

        return Platform::Nodifi;
    }
}
