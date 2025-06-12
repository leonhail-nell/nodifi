<?php

declare(strict_types=1);

use App\AccountSettings\Group\Http\Controllers\GetThemeController;
use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use App\Data\Groups as Groups;
use App\Enums\BrandLogoPreference;
// use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetThemeController::class, function () {
    it('prevents access for an unauthenticated user', function () {
        getJson(route('api.v2.account-settings.group.theme.show'))
            ->assertUnauthorized();
    });

    it('can get the users group theme data if set', function () {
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

        Passport::actingAs($user);

        getJson(route('api.v2.account-settings.group.theme.show'))
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(GroupThemeData::class)
                    ->and($response->json())
                    ->primary->toEqual('#000000')
                    ->secondary->toEqual('#000000')
                    ->tertiary->toEqual('#000000')
                    ->branding->logos->crmLogo->toContain()
                    ->branding->logos->small->light->toContain($smallLightLogo)
                    ->branding->logos->large->light->toContain($largeLightLogo)
                    ->branding->logos->large->dark->toContain($largeDarkLogo)
                    ->sidebar->main->toEqual('#666666')
                    ->sidebar->contrast->toEqual('#111111')
                    ->sidebar->contrastText->toEqual('#222222')
                    ->sidebar->logoPreference->toEqual(BrandLogoPreference::Dark->value)
            );
    });

    it('returns default values', function () {
        $user = $this->resolveActor('user');

        Passport::actingAs($user);

        getJson(route('api.v2.account-settings.group.theme.show'))
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(GroupThemeData::class)
                    ->and($response->json())
                    ->primary->toEqual('#201547')
                    ->secondary->toEqual('#685BC7')
                    ->tertiary->toEqual('#009CDE')
                    ->branding->logos->crmLogo->toBeNull()
                    ->branding->logos->small->light->toBeNull()
                    ->branding->logos->large->light->toBeNull()
                    ->branding->logos->large->dark->toBeNull()
                    ->sidebar->main->toEqual('#201547')
                    ->sidebar->contrast->toEqual('#FFFFFF')
                    ->sidebar->contrastText->toEqual('#FFFFFF')
                    ->sidebar->logoPreference->toEqual(BrandLogoPreference::Light->value)
            );
    });
});
