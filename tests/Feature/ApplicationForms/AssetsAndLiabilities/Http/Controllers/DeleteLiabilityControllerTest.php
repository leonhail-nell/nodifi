<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('deletes a liability, but not the attached people or application', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $liability = FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::HECSHELP(),
        ]))
        ->attachApplication($application)
        ->liabilities->first();

    Passport::actingAs($actor);

    deleteJson(route('api.v2.applications.forms.assets-liabilities.liabilities.destroy', [
        'application' => $application,
        'liability' => $liability,
    ]))
        ->assertNoContent();

    expect(Liability::find($liability->id))->toBeNull();
    expect(Application::count())->toBeOne();
});

it('does not delete a liability that has other attached financial object entities', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $liability = FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => Kinds\Asset::motorVehicle(),
        ]))
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::carLoan(),
        ]))
        ->attachApplication($application)
        ->liabilities->first();

    Passport::actingAs($actor);

    deleteJson(route('api.v2.applications.forms.assets-liabilities.liabilities.destroy', [
        'application' => $application,
        'liability' => $liability,
    ]))
        ->assertBadRequest()
        ->assertValidationFields('liability');

    expect(Liability::find($liability->id))->not->toBeNull();
});

it('does not delete a liability with an incorrect kind', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $liability = FinancialObject::empty()
        ->addLiability(Liability::factory()->create([
            'kind_id' => Kinds\Liability::carLoan(),
        ]))
        ->attachApplication($application)
        ->liabilities->first();

    Passport::actingAs($actor);

    deleteJson(route('api.v2.applications.forms.assets-liabilities.liabilities.destroy', [
        'application' => $application,
        'liability' => $liability,
    ]))
        ->assertBadRequest()
        ->assertValidationFields('liability');

    expect(Liability::find($liability->id))->not->toBeNull();
});
