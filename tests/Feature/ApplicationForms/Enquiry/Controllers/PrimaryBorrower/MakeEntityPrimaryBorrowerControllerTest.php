<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower\MakeEntityPrimaryBorrowerController;
use App\ApplicationForms\Enquiry\Data\Responses\PrimaryBorrowerData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\PartTree\PartTree;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->saveMany([
        $this->primary = Business::factory()->primaryCompanyBusiness()->withAddress()->create(),
        $this->alternate = Business::factory()->commercialCompany()->withAddress()->create(),
    ]);
});

describe(MakeEntityPrimaryBorrowerController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.make-primary', [
                'application' => $this->application->guid,
                'business' => $this->alternate->id,
            ]))
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        patchJson(
            uri: route('api.v2.applications.forms.enquiry.business.make-primary', [
                'application' => $this->application->guid,
                'business' => $this->alternate->id,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('correctly changes the primary borrower to another commercial entity', function () {
        patchJson(
            uri: route('api.v2.applications.forms.enquiry.business.make-primary', [
                'application' => $this->application->guid,
                'business' => $this->alternate->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(PrimaryBorrowerData::class)
                    ->and($response->json())
                    ->id->toBe($this->alternate->id);

                $this->application->refresh();
                expect($this->application)
                    ->primaryBusiness()->id->toBe($this->alternate->id);
            });
    });

    it('removes the business as spvs when making it a primary borrower', function () {
        AddApplicationPart::make($this->application)
            ->add($this->alternate)
            ->toLoan()
            ->as(Part::specialPurposeVehicle())
            ->save();

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.business.make-primary', [
                'application' => $this->application->guid,
                'business' => $this->alternate->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertOk();

        expect(PartTree::make($this->application)->refresh()->specialPurposeVehicles())
            ->toBeEmpty();
    });

    it('can set a primary entity when there is not currently one set', function () {
        $this->application->businesses()->delete();

        $alternate = $this->application->businesses()->save(Business::factory()->create());

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.business.make-primary', [
                'application' => $this->application->guid,
                'business' => $alternate->id,
            ]),
            headers: $this->authenticateAsActor()
        )->assertOk();

        expect($this->application->refresh()->primaryBusiness()->id)
            ->toBe($alternate->id);
    });
});
