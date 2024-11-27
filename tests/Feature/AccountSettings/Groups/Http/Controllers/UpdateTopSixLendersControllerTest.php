<?php

declare(strict_types=1);

use App\AccountSettings\Group\Http\Controllers\UpdateTopSixLendersController;
use App\Exceptions\UserException;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\putJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

describe(UpdateTopSixLendersController::class, function () {
    it('will throw if the user does not have a default group set', function () {
        withoutExceptionHandling();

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
        ]));
    })->throws(UserException::class);

    it('prevents access for non group app manager users', function () {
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

    it('will allow the user to set only a couple of lenders', function () {
        Passport::actingAs($user = $this->resolveActor('group_app_manager'));
        $user->defaultGroup->update([
            'settings' => [
                'lenders' => [
                    'topSix' => [
                        'lenderOne',
                        'lenderTwo',
                        'lenderThree',
                        'lenderFour',
                        'lenderFive',
                        'lenderSix',
                    ],
                ],
            ],
        ]);

        putJson(route('api.v2.account-settings.group.update', [
            'lenderOne' => 'ANZ',
            'lenderTwo' => 'CBA',
        ]))
            ->assertNoContent();

        expect($user->refresh()->defaultGroup)
            ->settings->lenders->topSix->toEqual([
                'ANZ',
                'CBA',
            ]);
    });
})->only();
