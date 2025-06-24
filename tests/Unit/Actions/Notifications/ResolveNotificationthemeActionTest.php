<?php

declare(strict_types=1);

use App\Actions\Notifications\ResolveNotificationThemeAction;
use App\Data\Groups\GroupThemeData;
use App\Enums;
use App\Models\Application\Platform;
use Database\Seeders\PlatformsSeeder;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Platform');

beforeEach(function () {
    $this->artisan('db:seed', [
        '--class' => PlatformsSeeder::class,
    ]);
});

describe(ResolveNotificationThemeAction::class, function () {
    it('requires platform context', function () {
        app(ResolveNotificationThemeAction::class)->__invoke();
    })->throws(RuntimeException::class, 'Platform context is not set.');

    it('requires platform group for introducer portal platform', function () {
        $platform = Platform::make([
            'id' => Enums\Platform::IntroducerPortal->id(),
        ]);

        Context::add('platform', $platform);

        app(ResolveNotificationThemeAction::class)->__invoke();
    })->throws(RuntimeException::class, 'Group context is required for Introducer portal platform.');

    it('returns introducer portal group theme', function () {
        $user = $this->resolveActor('user');

        $platform = Platform::make([
            'id' => Enums\Platform::IntroducerPortal->id(),
        ]);

        $user->defaultGroup->settings->theme = GroupThemeData::fromArray([
            'primaryColour' => '#ABC123',
            'tertiaryColour' => '#DEF456',
            'largeDarkLogo' => 'large-dark-logo.png',
        ]);

        Context::add('platform', $platform);
        Context::add('platform-group', $user->defaultGroup);

        $theme = app(ResolveNotificationThemeAction::class)->__invoke();

        assert($theme instanceof \App\Data\NotificationThemeData);
        expect($theme->primaryColour)->toBe('#ABC123');
        expect($theme->accentColour)->toBe('#DEF456');
        expect($theme->logo)->toContain('large-dark-logo.png');
    });

    it('returns nodifi theme', function () {
        $platform = Platform::make([
            'id' => Enums\Platform::Nodifi->id(),
        ]);

        Context::add('platform', $platform);

        $theme = app(ResolveNotificationThemeAction::class)->__invoke();

        assert($theme instanceof \App\Data\NotificationThemeData);
        expect($theme->primaryColour)->toBe('#201547');
        expect($theme->accentColour)->toBe('#009CDE');
        expect($theme->logo)->toContain('nodifi-logo-dark.svg');
    });

    it('returns afx theme', function () {
        $platform = Platform::make([
            'id' => Enums\Platform::Afx->id(),
        ]);

        Context::add('platform', $platform);

        $theme = app(ResolveNotificationThemeAction::class)->__invoke();

        assert($theme instanceof \App\Data\NotificationThemeData);

        expect($theme->primaryColour)->toBe('#52BC77');
        expect($theme->accentColour)->toBe('#52BC77');
        expect($theme->logo)->toContain('asset-finance-exchange-dark.svg');
    });
});
