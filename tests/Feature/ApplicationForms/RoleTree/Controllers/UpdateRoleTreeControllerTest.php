<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Controllers\UpdateRoleTreeController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();
});

describe(UpdateRoleTreeController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        patchJson(
            uri: route('api.v2.applications.forms.role-tree.update', [
                'application' => $this->application->guid,
            ]),
            data: [
                'consolidatedGroupName' => 'Such and such.',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('update the consolidated group name', function () {
        patchJson(
            uri: route('api.v2.applications.forms.role-tree.update', [
                'application' => $this->application->guid,
            ]),
            data: [
                'consolidatedGroupName' => 'Such and such.',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect($this->application)
            ->loan->consolidated_group_name->toBe('Such and such.');
    });
});
