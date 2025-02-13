<?php

declare(strict_types=1);

use App\AccountSettings\Theme\Data\Responses\ThemeData;
use App\AccountSettings\Theme\Http\Controllers\GetThemeController;
use App\Data\Groups\GroupThemeData;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetThemeController::class, function () {
    it('prevents access for an unauthenticated user', function () {
        getJson(route('api.v2.account-settings.theme'))
            ->assertUnauthorized();
    });

    it('can get the users group theme data if set', function () {
        $user = $this->resolveActor('user');
        $user->defaultGroup->settings->theme = GroupThemeData::fromArray([
            'primaryColour' => '#000000',
            'secondaryColour' => '#000000',
            'tertiaryColour' => '#000000',
        ]);
        $user->defaultGroup->save();

        Passport::actingAs($user);

        getJson(route('api.v2.account-settings.theme'))
            ->assertOk()
            ->tap(
                fn ($response) => expect($response)
                    ->toHaveDataStructure(ThemeData::class)
                    ->and($response->json())
                    ->primaryColour->toEqual('#000000')
                    ->secondaryColour->toEqual('#000000')
                    ->tertiaryColour->toEqual('#000000')
            );
    });

    it('will fallback to the lmgaf theme if neither group or tenant theme set', function () {
        $user = $this->resolveActor('user');
        $user->defaultGroup->settings->theme = GroupThemeData::fromArray([]);
        $user->defaultGroup->save();

        $theme = tenant()->getInternal('theme');
        tenant()->setInternal('theme', []);

        Passport::actingAs($user);

        getJson(route('api.v2.account-settings.theme'))
            ->assertOk()
            ->tap(fn ($response) => expect($response)
                ->toHaveDataStructure(ThemeData::class)
                ->and($response->json())
                ->primaryColour->toEqual('#327E73')
                ->secondaryColour->toEqual('#416A9F')
                ->tertiaryColour->toEqual('#EA9B7B')
            );

        tenant()->setInternal('theme', $theme);
    });
});
