<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\ClientApi\Scope;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Dedoc\Scramble\Support\Generator\SecuritySchemes\OAuthFlow;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class ScrambleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Scramble::configure()
            ->routes(function ($route) {
                return Str::startsWith($route->uri, [
                    'api/v2/client/leads',
                    'api/client/referrals',
                    'api/client/lixi/applications',
                    'api/client/documents/credit-guide',
                    'api/client/documents/privacy-disclosure',
                    'oauth/token',
                ]);
            })
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::oauth2()
                        ->flow('clientCredentials', function (OAuthFlow $flow) {
                            $flow
                                ->tokenUrl(route('passport.token'))
                                ->refreshUrl(route('passport.token.refresh'));

                            foreach (Scope::cases() as $scope) {
                                $flow->addScope($scope->value, $scope->name);
                            }
                        })
                );
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });
    }
}
