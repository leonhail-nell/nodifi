<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\DeleteSecurityController;
use App\Models\Application\Application;
use App\User;

use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withPurchases()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->purchase = $this->application->purchases->first();
});

describe(DeleteSecurityController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate(User::factory()->create())
            ->save();

        deleteJson(route('api.v2.applications.enablement.securities.destroy', [
            'application' => $this->application->guid,
            'purchase' => $this->purchase->id,
        ]))->assertForbidden();
    });

    it('deletes the security record', function () {
        deleteJson(route('api.v2.applications.enablement.securities.destroy', [
            'application' => $this->application->guid,
            'purchase' => $this->purchase->id,
        ]))->assertNoContent();

        expect($this->purchase->fresh())->toBeNull();
    });
});
