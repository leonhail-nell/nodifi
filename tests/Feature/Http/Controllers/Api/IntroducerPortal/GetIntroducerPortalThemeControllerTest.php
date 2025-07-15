<?php

declare(strict_types=1);

use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use App\Data\Groups;
use App\Enums\BrandLogoPreference;
use App\Http\Controllers\Api\IntroducerPortal\GetIntroducerPortalThemeController;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Platform');

describe(GetIntroducerPortalThemeController::class, function () {
    it('returns ok response with correct structure', function () {
        $user = $this->resolveActor('user');

        $crmLogo = 'logo.png';
        $largeLightLogo = 'large-light-logo.png';
        $largeDarkLogo = 'large-dark-logo.png';
        $smallLightLogo = 'small-light-logo.png';

        $user->defaultGroup->settings->theme = Groups\GroupThemeData::fromArray([
            'primaryColour' => '#000000',
            'secondaryColour' => '#000000',
            'tertiaryColour' => '#000000',
            'logoPath' => $crmLogo,
            'largeLightLogo' => $largeLightLogo,
            'largeDarkLogo' => $largeDarkLogo,
            'smallLightLogo' => $smallLightLogo,
            'sidebarColour' => '#666666',
            'sidebarTextColour' => '#222222',
            'sidebarContrastColour' => '#111111',
            'sidebarLogoPreference' => BrandLogoPreference::Dark->value,
        ]);

        $user->defaultGroup->save();

        $this->call('GET', 'https://pilot.introducer.test/api/v2/introducer-portal/theme')
            ->assertOk()
            ->assertJsonStructure(GroupThemeData::structure())
            ->assertJson(
                fn (AssertableJson $json) => $json
                    ->where('primary', '#000000')
                    ->where('secondary', '#000000')
                    ->where('tertiary', '#000000')
                    ->where('branding.logos.small.light', '/storage/small-light-logo.png')
                    ->where('branding.logos.small.dark', null)
                    ->where('branding.logos.large.light', '/storage/large-light-logo.png')
                    ->where('branding.logos.large.dark', '/storage/large-dark-logo.png')
                    ->where('branding.logos.crmLogo', '/storage/logo.png')
                    ->where('sidebar.main', '#666666')
                    ->where('sidebar.contrast', '#111111')
                    ->where('sidebar.contrastText', '#222222')
                    ->where('sidebar.logoPreference', 'dark')
            );
    });
});
