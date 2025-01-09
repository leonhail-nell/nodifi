<?php

declare(strict_types=1);

use App\Http\Controllers\Api\GetFormulasController;
use Database\Seeders\Tenant\App\FormulaSeeder;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Api');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
});

describe(GetFormulasController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.formulas.index'))
            ->assertUnauthorized();
    });

    it('returns all formulas', function () {
        $this->seed(FormulaSeeder::class);

        Passport::actingAs($this->actor);

        getJson(route('api.v2.formulas.index'))
            ->assertOk()
            ->assertJsonStructure([
                '*' => [
                    'title',
                    'formula',
                    'subtitle',
                ],
            ]);
    });
});
