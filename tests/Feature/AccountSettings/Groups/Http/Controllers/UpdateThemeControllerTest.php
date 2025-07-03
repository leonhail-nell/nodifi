<?php

declare(strict_types=1);

namespace Tests\Feature\AccountSettings\Groups\Http\Controllers;

use App\AccountSettings\Group\Http\Controllers\UpdateThemeController;
use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use App\Data\Groups as Groups;
use App\Enums\BrandLogoPreference;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(UpdateThemeController::class, function () {
    it('prevents access for an unauthenticated user', function () {
        postJson(route('api.v2.account-settings.group.theme.update'))
            ->assertUnauthorized();
    });

    it('prevents update if the user has no default group set', function () {
        /** @var User $user */
        $user = $this->resolveActor('user');
        $user->defaultGroup()->dissociate()->save();

        Passport::actingAs($user->refresh());

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'primaryColour' => '#111111',
            'secondaryColour' => '#222222',
            'tertiaryColour' => '#333333',
            'sidebar' => [
                'main' => '#444444',
                'contrastText' => '#555555',
                'contrast' => '#666666',
                'logoPreference' => BrandLogoPreference::Light->value,
            ],
        ])
            ->assertInternalServerError();
    });

    it('can update the users group theme and logos', function () {
        Storage::fake();

        /** @var User $user */
        $user = $this->resolveActor('group_app_manager');
        Passport::actingAs($user);

        $lightLogo = UploadedFile::fake()->image('light_logo.png');
        $darkLogo = UploadedFile::fake()->image('dark_logo.png');
        $appIcon = UploadedFile::fake()->image('app_icon.png');
        $introducerPortalHeroImage = UploadedFile::fake()->image('hero_image.png');

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'primaryColour' => '#ABCDEF',
            'secondaryColour' => '#FEDCBA',
            'tertiaryColour' => '#123456',
            'lightLogo' => $lightLogo,
            'darkLogo' => $darkLogo,
            'appIcon' => $appIcon,
            'sidebar' => [
                'main' => '#654321',
                'contrastText' => '#ABC123',
                'contrast' => '#DEF456',
                'logoPreference' => BrandLogoPreference::Dark->value,
            ],
            'introducerPortalHeroImage' => $introducerPortalHeroImage,
        ])
            ->assertCreated()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(GroupThemeData::class)
                    ->and($response->json())
                    ->primary->toEqual('#ABCDEF')
                    ->secondary->toEqual('#FEDCBA')
                    ->tertiary->toEqual('#123456')
                    ->branding->logos->crmLogo->toBeNull()
                    ->branding->logos->small->light->toBeString()
                    ->branding->logos->large->light->toBeString()
                    ->branding->logos->large->dark->toBeString()
                    ->sidebar->main->toEqual('#654321')
                    ->sidebar->contrastText->toEqual('#ABC123')
                    ->sidebar->contrast->toEqual('#DEF456')
                    ->sidebar->logoPreference->toEqual(BrandLogoPreference::Dark->value)
            );

        $user->defaultGroup->refresh();
        expect($user->defaultGroup->settings->theme)
            ->primaryColour->toEqual('#ABCDEF')
            ->secondaryColour->toEqual('#FEDCBA')
            ->tertiaryColour->toEqual('#123456')
            ->sidebarColour->toEqual('#654321')
            ->sidebarTextColour->toEqual('#ABC123')
            ->sidebarContrastColour->toEqual('#DEF456')
            ->sidebarLogoPreference->toEqual(BrandLogoPreference::Dark->value);

        Storage::disk()->assertExists($user->defaultGroup->settings->theme->logoPath);
        Storage::disk()->assertExists($user->defaultGroup->settings->theme->largeLightLogo);
        Storage::disk()->assertExists($user->defaultGroup->settings->theme->largeDarkLogo);
        Storage::disk()->assertExists($user->defaultGroup->settings->theme->introducerPortalHeroImage);
    });

    it('validates theme data for primary colour', function () {
        /** @var User $user */
        $user = $this->resolveActor('group_app_manager');
        Passport::actingAs($user);

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'primaryColour' => 'not_a_hex',
            'secondaryColour' => '#222222',
            'tertiaryColour' => '#333333',
            'sidebar' => [
                'main' => '#444444',
                'contrastText' => '#555555',
                'contrast' => '#666666',
                'logoPreference' => BrandLogoPreference::Light->value,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['primaryColour']);
    });

    it('validates theme data for sidebar main colour', function () {
        /** @var User $user */
        $user = $this->resolveActor('group_app_manager');
        Passport::actingAs($user);

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'primaryColour' => '#111111',
            'secondaryColour' => '#222222',
            'tertiaryColour' => '#333333',
            'sidebar' => [
                'main' => 'not_a_hex',
                'contrastText' => '#555555',
                'contrast' => '#666666',
                'logoPreference' => BrandLogoPreference::Light->value,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sidebar.main']);
    });

    it('validates logo data for lightLogo', function () {
        /** @var User $user */
        $user = $this->resolveActor('group_app_manager');
        Passport::actingAs($user);

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'primaryColour' => '#111111',
            'secondaryColour' => '#222222',
            'tertiaryColour' => '#333333',
            'lightLogo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            'sidebar' => [
                'main' => '#444444',
                'contrastText' => '#555555',
                'contrast' => '#666666',
                'logoPreference' => BrandLogoPreference::Light->value,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lightLogo']);
    });

    it('validates logo data for darkLogo', function () {
        /** @var User $user */
        $user = $this->resolveActor('group_app_manager');
        Passport::actingAs($user);

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'primaryColour' => '#111111',
            'secondaryColour' => '#222222',
            'tertiaryColour' => '#333333',
            'darkLogo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            'sidebar' => [
                'main' => '#444444',
                'contrastText' => '#555555',
                'contrast' => '#666666',
                'logoPreference' => BrandLogoPreference::Light->value,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['darkLogo']);
    });

    it('validates logo data for appIcon', function () {
        /** @var User $user */
        $user = $this->resolveActor('group_app_manager');
        Passport::actingAs($user);

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'primaryColour' => '#111111',
            'secondaryColour' => '#222222',
            'tertiaryColour' => '#333333',
            'appIcon' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            'sidebar' => [
                'main' => '#444444',
                'contrastText' => '#555555',
                'contrast' => '#666666',
                'logoPreference' => BrandLogoPreference::Light->value,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['appIcon']);
    });

    it('allows partial updates for logos', function () {
        Storage::fake();

        /** @var User $user */
        $user = $this->resolveActor('group_app_manager');
        Passport::actingAs($user);

        $initialLightLogoPath = 'initial_light.png';
        $initialDarkLogoPath = 'initial_dark.png';
        Storage::disk()->put($initialLightLogoPath, UploadedFile::fake()->image('initial_light.png')->getContent());
        Storage::disk()->put($initialDarkLogoPath, UploadedFile::fake()->image('initial_dark.png')->getContent());

        $user->defaultGroup->settings->theme = Groups\GroupThemeData::fromArray([
            'primaryColour' => '#000000',
            'secondaryColour' => '#000000',
            'tertiaryColour' => '#000000',
            'logoPath' => 'old_logo.png',
            'largeLightLogo' => $initialLightLogoPath,
            'largeDarkLogo' => $initialDarkLogoPath,
            'sidebarColour' => '#666666',
            'sidebarTextColour' => '#222222',
            'sidebarContrastColour' => '#111111',
            'sidebarLogoPreference' => BrandLogoPreference::Dark->value,
        ]);
        $user->defaultGroup->save();

        $newLightLogo = UploadedFile::fake()->image('new_light_logo.png');

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'lightLogo' => $newLightLogo,
        ])
            ->assertCreated();

        $theme = $user->refresh()->defaultGroup->settings->theme;
        Storage::disk()->assertExists($theme->largeLightLogo);
        expect($theme->largeLightLogo)->not->toEqual($initialLightLogoPath);
        expect($theme->largeDarkLogo)->toEqual($initialDarkLogoPath);
        expect($theme->logoPath)->toEqual('old_logo.png');
    });

    it('validates introducer portal hero image', function () {
        /** @var User $user */
        $user = $this->resolveActor('group_app_manager');
        Passport::actingAs($user);

        postJson(route('api.v2.account-settings.group.theme.update'), [
            'primaryColour' => '#111111',
            'secondaryColour' => '#222222',
            'tertiaryColour' => '#333333',
            'introducerPortalHeroImage' => UploadedFile::fake()->create('hero', 2500),
            'sidebar' => [
                'main' => '#444444',
                'contrastText' => '#555555',
                'contrast' => '#666666',
                'logoPreference' => BrandLogoPreference::Light->value,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'introducerPortalHeroImage' => [
                    'The introducer portal hero image field must be an image.',
                    'The introducer portal hero image field must not be greater than 2048 kilobytes.',
                ],
            ]);
    });
});
