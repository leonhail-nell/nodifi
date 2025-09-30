<?php

declare(strict_types=1);

use App\Actions\Notifications\ResolveNotificationThemeAction;
use App\Data\Groups\GroupThemeData;
use App\Enums;
use App\Models\Application\Group;
use App\Models\Application\Platform;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Platform');

describe(class_basename(ResolveNotificationThemeAction::class), function () {
    it('requires platform context', function () {
        app(ResolveNotificationThemeAction::class)->forCurrentContext();
    })->throws(RuntimeException::class, 'Platform context is not set.');

    it('requires platform group for introducer portal platform', function () {
        $platform = Platform::make([
            'id' => Enums\Platform::IntroducerPortal->id(),
        ]);

        Context::add('platform', $platform);

        app(ResolveNotificationThemeAction::class)->forCurrentContext();
    })->throws(RuntimeException::class, 'Group context is required for Introducer or Customer portal platform.');

    it('requires platform group for customer portal platform', function () {
        $platform = Platform::make([
            'id' => Enums\Platform::CustomerPortal->id(),
        ]);

        Context::add('platform', $platform);

        app(ResolveNotificationThemeAction::class)->forCurrentContext();
    })->throws(RuntimeException::class, 'Group context is required for Introducer or Customer portal platform.');

    it('returns customer portal group theme', function () {
        $user = $this->resolveActor('user');

        $platform = Platform::make([
            'id' => Enums\Platform::CustomerPortal->id(),
        ]);

        $user->defaultGroup->settings->theme = GroupThemeData::fromArray([
            'primaryColour' => '#ABC123',
            'tertiaryColour' => '#DEF456',
            'largeDarkLogo' => 'large-dark-logo.png',
        ]);

        Context::add('platform', $platform);
        Context::add('platform-group', $user->defaultGroup);

        $theme = app(ResolveNotificationThemeAction::class)->forCurrentContext();

        assert($theme instanceof \App\Data\NotificationThemeData);
        expect($theme->primaryColour)->toBe('#ABC123');
        expect($theme->accentColour)->toBe('#DEF456');
        expect($theme->logo)->toContain('large-dark-logo.png');
    });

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

        $theme = app(ResolveNotificationThemeAction::class)->forCurrentContext();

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

        $theme = app(ResolveNotificationThemeAction::class)->forCurrentContext();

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

        $theme = app(ResolveNotificationThemeAction::class)->forCurrentContext();

        assert($theme instanceof \App\Data\NotificationThemeData);

        expect($theme->primaryColour)->toBe('#52BC77');
        expect($theme->accentColour)->toBe('#52BC77');
        expect($theme->logo)->toContain('asset-finance-exchange-dark.svg');
    });

    it('returns the CRM theme for system notifications from the Nodifi platform', function () {
        Platform::make([
            'id' => Enums\Platform::Nodifi->id(),
        ]);

        $myCrmUser = User::factory()
            ->withDefaultGroup([
                'crm' => Enums\Crm::MyCRM,
            ])
            ->create([
                'platform' => Enums\Platform::Nodifi->value,
            ]);

        $nodifiCrmUser = User::factory()
            ->withDefaultGroup([
                'crm' => Enums\Crm::NodifiCRM,
            ])
            ->create([
                'platform' => Enums\Platform::Nodifi->value,
            ]);

        $nodifiUser = User::factory()
            ->withDefaultGroup([
                'crm' => null,
            ])
            ->create([
                'platform' => Enums\Platform::Nodifi->value,
            ]);

        $myCrmTheme = app(ResolveNotificationThemeAction::class)->forSystemNotification($myCrmUser);
        $nodifiCrmTheme = app(ResolveNotificationThemeAction::class)->forSystemNotification($nodifiCrmUser);
        $nodifiTheme = app(ResolveNotificationThemeAction::class)->forSystemNotification($nodifiUser);

        expect($myCrmTheme)
            ->primaryColour->toBe('#001166')
            ->accentColour->toBe('#001166')
            ->logo->toContain('img/mycrm');

        expect($nodifiCrmTheme)
            ->primaryColour->toBe(config('platforms.nodifi.primary_colour'))
            ->accentColour->toBe(config('platforms.nodifi.tertiary_colour'))
            ->logo->toContain('img/nodifi_crm');

        expect($nodifiTheme)
            ->primaryColour->toBe(config('platforms.nodifi.primary_colour'))
            ->accentColour->toBe(config('platforms.nodifi.tertiary_colour'))
            ->logo->toContain('defaults/nodifi');
    });

    it('returns the broker group\'s theme for client notifications from the Nodifi platform', function () {
        Platform::make([
            'id' => Enums\Platform::Nodifi->id(),
        ]);

        $myCrmUser = User::factory()
            ->withDefaultGroup([
                'crm' => Enums\Crm::MyCRM,
            ])
            ->create([
                'platform' => Enums\Platform::Nodifi->value,
            ]);
        $myCrmUser->defaultGroup->settings->theme = GroupThemeData::fromArray([
            'primaryColour' => '#ABC123',
            'tertiaryColour' => '#DEF456',
            'largeDarkLogo' => 'custom.png',
        ]);
        $myCrmUser->defaultGroup->save();

        $nodifiCrmUser = User::factory()
            ->withDefaultGroup([
                'crm' => Enums\Crm::NodifiCRM,
            ])
            ->create([
                'platform' => Enums\Platform::Nodifi->value,
            ]);
        $nodifiCrmUser->defaultGroup->settings->theme = GroupThemeData::fromArray([
            'primaryColour' => '#ABC123',
            'tertiaryColour' => '#DEF456',
            'largeDarkLogo' => 'custom.png',
        ]);
        $nodifiCrmUser->defaultGroup->save();

        $nodifiUser = User::factory()
            ->withDefaultGroup([
                'crm' => null,
            ])
            ->create([
                'platform' => Enums\Platform::Nodifi->value,
            ]);
        $nodifiUser->defaultGroup->settings->theme = GroupThemeData::fromArray([
            'primaryColour' => '#ABC123',
            'tertiaryColour' => '#DEF456',
            'largeDarkLogo' => 'custom.png',
        ]);
        $nodifiUser->defaultGroup->save();

        $myCrmTheme = app(ResolveNotificationThemeAction::class)->forClientNotification($myCrmUser);
        $nodifiCrmTheme = app(ResolveNotificationThemeAction::class)->forClientNotification($nodifiCrmUser);
        $nodifiTheme = app(ResolveNotificationThemeAction::class)->forClientNotification($nodifiUser);

        expect($myCrmTheme)
            ->primaryColour->toBe('#ABC123')
            ->accentColour->toBe('#DEF456')
            ->logo->toContain('custom.png');

        expect($nodifiCrmTheme)
            ->primaryColour->toBe('#ABC123')
            ->accentColour->toBe('#DEF456')
            ->logo->toContain('custom.png');

        expect($nodifiTheme)
            ->primaryColour->toBe('#ABC123')
            ->accentColour->toBe('#DEF456')
            ->logo->toContain('custom.png');
    });

    it('returns the AFX theme for system notifications from the AFX platform', function () {
        Platform::make([
            'id' => Enums\Platform::Afx->id(),
        ]);

        $afxUser = User::factory()
            ->withDefaultGroup([
                'crm' => Enums\Crm::MyCRM,
            ])
            ->create([
                'platform' => Enums\Platform::Afx->value,
            ]);

        $afxTheme = app(ResolveNotificationThemeAction::class)->forSystemNotification($afxUser);

        expect($afxTheme)
            ->primaryColour->toBe(config('platforms.afx.primary_colour'))
            ->accentColour->toBe(config('platforms.afx.tertiary_colour'))
            ->logo->toContain('img/asset-finance-exchange');
    });

    it('returns the AFX theme for client notifications from the AFX platform', function () {
        Platform::make([
            'id' => Enums\Platform::Afx->id(),
        ]);

        $afxUser = User::factory()
            ->withDefaultGroup([
                'crm' => Enums\Crm::MyCRM,
            ])
            ->create([
                'platform' => Enums\Platform::Afx->value,
            ]);

        $afxTheme = app(ResolveNotificationThemeAction::class)->forClientNotification($afxUser);

        expect($afxTheme)
            ->primaryColour->toBe(config('platforms.afx.primary_colour'))
            ->accentColour->toBe(config('platforms.afx.tertiary_colour'))
            ->logo->toContain('img/asset-finance-exchange');
    });

    it('returns the destination broker group\'s theme for system notifications from the Introducer Portal', function () {
        $portalUser = User::factory()
            ->withDefaultGroup([
                'crm' => null,
                'destination_group_id' => $brokerGroup = Group::factory()->create(),
            ])
            ->create([
                'platform' => Enums\Platform::IntroducerPortal->value,
            ]);

        $brokerGroup->settings->theme = GroupThemeData::fromArray([
            'primaryColour' => '#ABC123',
            'tertiaryColour' => '#DEF456',
            'largeDarkLogo' => 'custom.png',
        ]);
        $brokerGroup->save();

        $portalTheme = app(ResolveNotificationThemeAction::class)->forSystemNotification($portalUser);

        expect($portalTheme)
            ->primaryColour->toBe('#ABC123')
            ->accentColour->toBe('#DEF456')
            ->logo->toContain('custom.png');
    });

    it('returns the destination broker group\'s theme for client notifications from the Introducer Portal', function () {
        $portalUser = User::factory()
            ->withDefaultGroup([
                'crm' => null,
                'destination_group_id' => $brokerGroup = Group::factory()->create(),
            ])
            ->create([
                'platform' => Enums\Platform::IntroducerPortal->value,
            ]);

        $brokerGroup->settings->theme = GroupThemeData::fromArray([
            'primaryColour' => '#ABC123',
            'tertiaryColour' => '#DEF456',
            'largeDarkLogo' => 'custom.png',
        ]);
        $brokerGroup->save();

        $portalTheme = app(ResolveNotificationThemeAction::class)->forClientNotification($portalUser);

        expect($portalTheme)
            ->primaryColour->toBe('#ABC123')
            ->accentColour->toBe('#DEF456')
            ->logo->toContain('custom.png');
    });
});
