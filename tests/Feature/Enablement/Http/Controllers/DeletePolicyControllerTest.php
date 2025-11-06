<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\User;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->application->purchases()->save($this->policy = Purchase::factory()->create([
        'kind_id' => (string) PurchaseKind::insurance(),
        'purchase_price' => 1200,
        'description' => 'test',
        'required_loan_amount' => 1200,
        'vendor_name' => 'AAI - GIO',
        'is_financed' => 1,
    ]));
});

it('authorizes the endpoint', function () {
    $this->application
        ->owner()->associate(User::factory()->create())
        ->save();

    deleteJson(route('api.v2.applications.enablement.policies.destroy', [
        'application' => $this->application->guid,
        'policy' => $this->policy->id,
    ]))->assertForbidden();
});

it('deletes the policy record', function () {
    deleteJson(route('api.v2.applications.enablement.policies.destroy', [
        'application' => $this->application->guid,
        'policy' => $this->policy->id,
    ]))->assertNoContent();

    expect($this->policy->fresh())->toBeNull();
});
