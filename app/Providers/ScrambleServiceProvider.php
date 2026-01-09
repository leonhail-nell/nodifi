<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\ClientApi\Scope;
use App\Enums\Platform;
use App\ExternalApi\Enums\PartnerScopes;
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
                'api/v2/client/leads',
                'api/client/lixi/applications',
                'api/client/documents/credit-guide',
                'api/client/documents/privacy-disclosure',
                'api/partners',
                'oauth/token',
            ]
        };

        $routes = array_merge($platformRoutes, $sharedRoutes);

        Scramble::configure()
            ->routes(function ($route) use ($routes) {
                return Str::startsWith($route->uri, $routes);
            })
            ->withDocumentTransformers(function (OpenApi $document) {
                $document->secure(
                    SecurityScheme::oauth2()
                        ->flow('clientCredentials', function (OAuthFlow $flow) {
                            $flow
                                ->tokenUrl(route('passport.token'))
                                ->refreshUrl(route('passport.token.refresh'));

                            foreach ([
                                ...Scope::cases(),
                                ...PartnerScopes::cases(),
                            ] as $scope) {
                                $flow->addScope($scope->value, $scope->name);
                            }
                        })
                );
                $document->secure(
                    SecurityScheme::http('bearer')
                );
            })->afterOpenApiGenerated(function ($data) {});
    }

    private function platform(): Platform
    {
        if (Str::of(request()->url())->contains('exchange')) {
            return Platform::Afx;
        }

        return Platform::Nodifi;
    }
}
