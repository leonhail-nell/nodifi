<?php

declare(strict_types=1);

use App\ApplicationForms\RoleTree\Controllers\RemoveNodeFromRoleTreeController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);
});

describe(RemoveNodeFromRoleTreeController::class, function () {
    it('authorizes the endpoint', function () {
        $notYourApplication = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->resolveActor('group_app_manager')->id,
            ]);

        $applicantPart = AddApplicationPart::make($notYourApplication)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.destroy', [
                'application' => $notYourApplication->guid,
                'part' => $applicantPart->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('deletes a node from the role tree', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $partToRemove = AddApplicationPart::make($this->application)
            ->add(Person::factory()->create())
            ->to($applicant)
            ->as(Kinds\Part::trustee())
            ->save();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.destroy', [
                'application' => $this->application->guid,
                'part' => $partToRemove->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNoContent();

        expect(Part::find($partToRemove->id))->toBeNull();
        expect(Part::find($applicantPart->id))->not->toBeNull();
        expect($this->application->refresh()->loan)->not->toBeNull();
        expect(Business::find($applicant->id))->not->toBeNull();
    });

    it('deletes an spv from the role tree', function () {
        $part = AddApplicationPart::make($this->application)
            ->add($spv = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.destroy', [
                'application' => $this->application->guid,
                'part' => $part->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNoContent();

        expect(Part::find($part->id))->toBeNull();
        expect($this->application->refresh()->loan)->not->toBeNull();
        expect(Business::find($spv->id))->not->toBeNull();
    });

    it('does not delete a part that is not in the role tree', function () {
        AddApplicationPart::make($otherApplication = Application::factory()->withLoan()->create())
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $partToRemove = AddApplicationPart::make($otherApplication)
            ->add(Person::factory()->create())
            ->to($applicant)
            ->as(Kinds\Part::trustee())
            ->save();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.destroy', [
                'application' => $this->application->guid,
                'part' => $partToRemove->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertNotFound();

        expect(Part::find($partToRemove->id))->not->toBeNull();
    });

    it('does not delete the primary borrower', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        deleteJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.destroy', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertBadRequest()
            ->assertValidationFields('node');

        expect(Part::find($applicantPart->id))->not->toBeNull();
    });
});
