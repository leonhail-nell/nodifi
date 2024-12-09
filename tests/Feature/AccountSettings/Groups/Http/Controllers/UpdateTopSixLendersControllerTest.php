<?php

declare(strict_types=1);

use App\AccountSettings\Group\Http\Controllers\UpdateTopSixLendersController;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\putJson;

uses(TenantedTestCase::class);

describe(UpdateTopSixLendersController::class, function () {
    it('prevents access for if the user does not have a default group set', function () {
        $user = $this->resolveActor('group_app_manager');
        $user->defaultGroup()->dissociate()->save();

        Passport::actingAs($user->refresh());

        putJson(route('api.v2.account-settings.group.update', [
            'lenderOne' => 'lenderOne',
            'lenderTwo' => 'lenderTwo',
            'lenderThree' => 'lenderThree',
            'lenderFour' => 'lenderFour',
            'lenderFive' => 'lenderFive',
            'lenderSix' => 'lenderSix',
        ]))->assertForbidden();
    });

    it('prevents access for a non authorised user role', function () {
        Passport::actingAs($this->resolveActor('user'));

        putJson(route('api.v2.account-settings.group.update', [
            'lenderOne' => 'lenderOne',
            'lenderTwo' => 'lenderTwo',
            'lenderThree' => 'lenderThree',
            'lenderFour' => 'lenderFour',
            'lenderFive' => 'lenderFive',
            'lenderSix' => 'lenderSix',
        ]))
            ->assertForbidden();
    });

    it('can update the users default groups top six lenders', function () {
        Passport::actingAs($user = $this->resolveActor('group_app_manager'));

        putJson(route('api.v2.account-settings.group.update', [
            'lenderOne' => 'lenderOne',
            'lenderTwo' => 'lenderTwo',
            'lenderThree' => 'lenderThree',
            'lenderFour' => 'lenderFour',
            'lenderFive' => 'lenderFive',
            'lenderSix' => 'lenderSix',
        ]))
            ->assertNoContent();

        expect($user->refresh()->defaultGroup)
            ->settings->lenders->topSix->toEqual([
                'lenderOne',
                'lenderTwo',
                'lenderThree',
                'lenderFour',
                'lenderFive',
                'lenderSix',
            ]);
    });

    it('prevents the user setting the same top six lender value', function () {
        Passport::actingAs($user = $this->resolveActor('group_app_manager'));

        putJson(route('api.v2.account-settings.group.update', [
            'lenderOne' => 'lenderOne',
            'lenderTwo' => 'lenderOne',
            'lenderThree' => 'lenderOne',
            'lenderFour' => 'lenderFour',
            'lenderFive' => 'lenderFive',
            'lenderSix' => 'lenderSix',
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'lenderOne',
                'lenderTwo',
                'lenderThree',
            );
    });

    it('prevents the user from updating only a few users', function () {
        Passport::actingAs($user = $this->resolveActor('group_app_manager'));

        putJson(route('api.v2.account-settings.group.update', [
            'lenderOne' => 'ANZ',
            'lenderTwo' => 'CBA',
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'lenderThree',
                'lenderFour',
                'lenderFive',
                'lenderSix',
            );
    });

    it('will allow the different user roles to set their lenders according', function (string $userRole) {
        Passport::actingAs($user = $this->resolveActor($userRole));

        putJson(route('api.v2.account-settings.group.update', [
            'lenderOne' => 'lenderOne',
            'lenderTwo' => 'lenderTwo',
            'lenderThree' => 'lenderThree',
            'lenderFour' => 'lenderFour',
            'lenderFive' => 'lenderFive',
            'lenderSix' => 'lenderSix',
        ]))
            ->assertNoContent();

        expect($user->refresh()->defaultGroup)
            ->settings->lenders->topSix->toEqual([
                'lenderOne',
                'lenderTwo',
                'lenderThree',
                'lenderFour',
                'lenderFive',
                'lenderSix',
            ]);
    })->with([
        'Group App Manager' => 'group_app_manager',
        'Tenant App Manager' => 'tenant_app_manager',
        'Admin' => 'admin',
    ]);
});
