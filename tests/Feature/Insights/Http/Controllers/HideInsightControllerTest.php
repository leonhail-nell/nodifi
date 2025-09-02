<?php

declare(strict_types=1);

use App\Insights\Http\Controllers\HideInsightController;
use App\Models\Application\Application;
use App\Models\Application\Insight;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()
        ->owned($this->resolveActor('user'))
        ->create();

    $this->application->insights()->saveMany([
        Insight::factory()
            ->fromEquifax()
            ->asAccount()->make(),

        Insight::factory()
            ->fromEquifax()
            ->asAddress()->make(),
    ]);
});

describe(HideInsightController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.applications.insights.hide', [
            'application' => $this->application->guid,
            'insight' => $this->application->insights->first()->id,
        ]))->assertUnauthorized();
    });

    it('can hide an insight', function () {
        Passport::actingAs($this->resolveActor('user'));

        expect($this
            ->application
            ->insights()
            ->hidden()
            ->count()
        )->toBe(0);

        postJson(route('api.v2.applications.insights.hide', [
            'application' => $this->application->guid,
            'insight' => $this->application->insights->first()->id,
        ]))->assertNoContent();

        expect($this
            ->application
            ->insights()
            ->hidden()
            ->count()
        )->toBe(1);
    });
});
