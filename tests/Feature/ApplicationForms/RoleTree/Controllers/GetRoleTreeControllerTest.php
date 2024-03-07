<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Controllers\GetRoleTreeController;
use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);
});

describe(GetRoleTreeController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.role-tree.index', [
            'application' => $this->application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.role-tree.index', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('return a formatted payload', function () {
        AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Part::applicant())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->to($applicant)
            ->as(Part::partner())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->to($applicant)
            ->as(Part::partner())
            ->save();

        AddApplicationPart::make($this->application)
            ->add($spv1 = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Part::specialPurposeVehicle())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Person::factory()->create())
            ->to($spv1)
            ->as(Part::trustee())
            ->save();

        getJson(
            route('api.v2.applications.forms.role-tree.index', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(RoleTreeData::class);
            });
    });
});
