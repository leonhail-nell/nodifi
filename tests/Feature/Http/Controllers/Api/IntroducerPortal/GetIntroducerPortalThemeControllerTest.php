<?php

declare(strict_types=1);

use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use App\Data\Groups as Groups;
use App\Enums\BrandLogoPreference;
use App\Http\Controllers\Api\IntroducerPortal\GetIntroducerPortalThemeController;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    tenant()->domains()->firstOrCreate([
        'domain' => 'pilot.introducer-portal.test',
    ]);
});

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

        $this->call('GET', 'https://pilot.introducer-portal.test/api/v2/introducer-portal/theme')
            ->assertOk()
            ->assertJsonStructure(GroupThemeData::structure());
    });
});
