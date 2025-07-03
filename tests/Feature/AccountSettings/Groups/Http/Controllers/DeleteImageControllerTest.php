<?php

declare(strict_types=1);

use App\AccountSettings\Group\Enum\BrandImageType;
use App\AccountSettings\Group\Http\Controllers\DeleteImageController;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

describe(DeleteImageController::class, function () {
    it('will prevent the user from deleting if the have no default group set', function () {
        $user = $this->resolveActor('group_app_manager');
        $user->defaultGroup()->dissociate()->save();

        Passport::actingAs($user->refresh());

        deleteJson(route('api.v2.account-settings.group.logo.delete', ['type' => 'crm']))
            ->assertForbidden();
    });

    it('will prevent a non-authorised user from resetting the logo', function () {
        Passport::actingAs($this->resolveActor('user'));

        deleteJson(route('api.v2.account-settings.group.logo.delete', ['type' => 'crm']))
            ->assertForbidden();
    });

    it('can reset the users default groups logo', function () {
        Passport::actingAs($user = $this->resolveActor('group_app_manager'));
        $user->defaultGroup->settings->theme->logoPath = 'logo.png';

        deleteJson(route('api.v2.account-settings.group.logo.delete', ['type' => 'crm']))
            ->assertNoContent();

        expect($user->refresh()->defaultGroup)
            ->settings->theme->logoPath->toBeNull();
    });

    it('can delete introducer portal hero image', function () {
        Passport::actingAs($user = $this->resolveActor('group_app_manager'));
        $user->defaultGroup->settings->theme->introducerPortalHeroImage = 'hero.png';

        deleteJson(route('api.v2.account-settings.group.logo.delete', ['type' => BrandImageType::IntroducerPortalHero]))
            ->assertNoContent();

        expect($user->refresh()->defaultGroup)
            ->settings->theme->introducerPortalHeroImage->toBeNull();
    });

    it('will still succeed if the users default group logo is not set', function () {
        Passport::actingAs($user = $this->resolveActor('group_app_manager'));
        $user->defaultGroup->settings->theme->logoPath = null;

        deleteJson(route('api.v2.account-settings.group.logo.delete', ['type' => 'crm']))
            ->assertNoContent();

        expect($user->refresh()->defaultGroup)
            ->settings->theme->logoPath->toBeNull();
    });
});
