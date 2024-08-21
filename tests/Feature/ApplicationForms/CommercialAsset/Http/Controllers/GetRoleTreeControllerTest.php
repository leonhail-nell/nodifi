<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommercialAsset\Controllers;

use App\ApplicationForms\CommercialAsset\EntityStructure\Http\Controllers\GetRoleTreeController;
use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);
});

describe(GetRoleTreeController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        getJson(
            route('api.v2.applications.forms.commercial-asset.entity-structure.index', [
                'application' => $this->application->guid,
            ])
        )
            ->assertForbidden();
    });

    it('returns 404 when no primary structure', function () {
        getJson(
            route('api.v2.applications.forms.commercial-asset.entity-structure.index', [
                'application' => $this->application->guid,
            ])
        )
            ->assertNotFound();
    });

    it('returns primary borrower structure', function () {
        AddApplicationPart::make($this->application)
            ->add(Business::factory()->companyTrustee()->create())
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        getJson(
            route('api.v2.applications.forms.commercial-asset.entity-structure.index', [
                'application' => $this->application->guid,
            ])
        )
            ->assertOk()
            ->assertJsonStructure(NodeData::structure());
    });
});
