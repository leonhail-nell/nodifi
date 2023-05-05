<?php

declare(strict_types=1);

namespace App\Providers;

use App\Nodifi\GlassGuide\Contracts\Client as GlassGuideClientContract;
use App\Nodifi\GlassGuide\GlassGuideClient;
use App\Nodifi\SimpleKyc\Verify\Contracts\Client as SimpleKycVerifyClientContract;
use App\Nodifi\SimpleKyc\Verify\SimpleKycVerifyClient;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class IntegrationsProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->bindSimpleKycVerifyClient();
        $this->bindGlassGuideClient();
    }

    private function bindSimpleKycVerifyClient()
    {
        $this->app->bind(SimpleKycVerifyClientContract::class, SimpleKycVerifyClient::class);

        $this->app->when(SimpleKycVerifyClient::class)
            ->needs('$baseUrl')
            ->give(Config::get('services.simplekyc.verify_api.base_url'));

        $this->app->when(SimpleKycVerifyClient::class)
            ->needs('$subscriptionKey')
            ->give(Config::get('services.simplekyc.verify_api.subscription_key'));

        $this->app->when(SimpleKycVerifyClient::class)
            ->needs('$username')
            ->give(Config::get('services.simplekyc.verify_api.username'));

        $this->app->when(SimpleKycVerifyClient::class)
            ->needs('$password')
            ->give(Config::get('services.simplekyc.verify_api.password'));

        $this->app->when(SimpleKycVerifyClient::class)
            ->needs('$tokenTimeout')
            ->give(fn () => (int) Config::get('services.simplekyc.verify_api.token_timeout'));
    }

    private function bindGlassGuideClient()
    {
        $this->app->bind(GlassGuideClientContract::class, GlassGuideClient::class);

        $this->app->when(GlassGuideClient::class)
            ->needs('$baseUrl')
            ->give(Config::get('services.glassguide.base_url'));

        $this->app->when(GlassGuideClient::class)
            ->needs('$username')
            ->give(Config::get('services.glassguide.username'));

        $this->app->when(GlassGuideClient::class)
            ->needs('$password')
            ->give(Config::get('services.glassguide.password'));
    }
}
