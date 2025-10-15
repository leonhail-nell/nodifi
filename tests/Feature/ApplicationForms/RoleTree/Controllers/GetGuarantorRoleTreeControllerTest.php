<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Controllers\GetGuarantorRoleTreeController;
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
        ->commercialIndividual()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);
});

describe(GetGuarantorRoleTreeController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.applications.forms.role-tree.guarantor.index', [
            'application' => $this->application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        getJson(
            route('api.v2.applications.forms.role-tree.guarantor.index', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('returns a formatted payload', function () {
        AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Part::applicant())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Part::guarantor())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->to($applicant)
            ->as(Part::partner())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Part::guarantor())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Person::factory()->create())
            ->toLoan()
            ->as(Part::guarantor())
            ->save();

        getJson(
            route('api.v2.applications.forms.role-tree.guarantor.index', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)->toHaveDataStructure(RoleTreeData::class);
            });
    });

    it('returns only the guarantors role', function () {
        AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Part::applicant())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Part::guarantor())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->to($applicant)
            ->as(Part::partner())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Part::guarantor())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Person::factory()->create())
            ->toLoan()
            ->as(Part::guarantor())
            ->save();

        getJson(
            route('api.v2.applications.forms.role-tree.guarantor.index', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('structures'))->toHaveCount(3);
            });
    });

    it('does not return guarantors for commercial application', function () {
        $this->application = Application::factory()
            ->commercialEntity()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Part::applicant())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Part::guarantor())
            ->save();

        getJson(
            route('api.v2.applications.forms.role-tree.guarantor.index', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('application-type');
    });

    it('does not return guarantors for consumer individual application', function () {
        $this->application = Application::factory()
            ->consumerIndividual()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Part::applicant())
            ->save();

        AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Part::guarantor())
            ->save();

        getJson(
            route('api.v2.applications.forms.role-tree.guarantor.index', [
                'application' => $this->application->guid,
            ]),
            $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('application-type');
    });
});
