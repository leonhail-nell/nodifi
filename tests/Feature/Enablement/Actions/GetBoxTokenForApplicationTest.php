<?php

declare(strict_types=1);

use App\Box\Enums\BoxScope;
use App\Box\Requests\DownscopeTokenRequest;
use App\Box\Requests\TokenRequest;
use App\Enablement\Actions\GetBoxTokenForApplication;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Blake2b;
use Lcobucci\JWT\Signer\Key\InMemory;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->app->singleton(Configuration::class, fn () => Configuration::forSymmetricSigner(
        new Blake2b(),
        InMemory::base64Encoded('MXQwTUJIMTdnTzBsRGpVcHhDVmpNcE1JSnB4VkJkMjg=') // This was generated with base64_encode(Str::random(32))
    ));

    $this->getBoxTokenForApplication = app(GetBoxTokenForApplication::class);
});

describe(GetBoxTokenForApplication::class, function () {
    it('returns null for no box related to the application', function () {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            DownscopeTokenRequest::class => MockResponse::fixture('it_downscopes_a_token'),
        ]);

        $application = Application::factory()->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $boxToken = $this->getBoxTokenForApplication->__invoke($application);

        expect($boxToken)->toBeNull();
    });

    it('returns box token for application with empty box scope', function () {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            DownscopeTokenRequest::class => MockResponse::fixture('it_downscopes_a_token'),
        ]);

        $application = Application::factory()->withBox()->create([
            'owner_user_id' => $this->resolveActor('user'),
        ]);

        $boxToken = $this->getBoxTokenForApplication->__invoke($application->refresh());

        expect($boxToken)->not->toBeNull();
    });

    it('returns box token for application', function () {
        Saloon::fake([
            TokenRequest::class => MockResponse::fixture('box_token_request'),
            DownscopeTokenRequest::class => MockResponse::fixture('it_downscopes_a_token'),
        ]);

        $application = Application::factory()->withBox()->create([
            'owner_user_id' => $user = $this->resolveActor('user'),
        ]);

        Passport::actingAs($user);

        $boxToken = $this->getBoxTokenForApplication->__invoke($application->refresh(), collect([
            BoxScope::BaseExplorer,
            BoxScope::ItemDownload,
            BoxScope::ItemUpload,
            BoxScope::ItemDelete,
            BoxScope::ItemRename,
        ])->toArray());

        expect($boxToken)->not->toBeNull();
    });
});
