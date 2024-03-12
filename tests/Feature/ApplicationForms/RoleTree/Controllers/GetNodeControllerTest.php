<?php

declare(strict_types=1);

use App\ApplicationForms\RoleTree\Controllers\GetNodeController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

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

describe(GetNodeController::class, function () {
    it('authorises the endpoint', function () {
        $otherApplication = Application::factory()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->resolveActor('admin')->id,
            ]);

        $part = AddApplicationPart::make($otherApplication)
            ->add(Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Part::applicant())
            ->save();

        getJson(
            route('api.v2.applications.forms.role-tree.show', [
                'application' => $otherApplication->guid,
                'part' => $part->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('returns node data', function () {
        $part = AddApplicationPart::make($this->application)
            ->add(Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Part::applicant())
            ->save();

        getJson(
            route('api.v2.applications.forms.role-tree.show', [
                'application' => $this->application->guid,
                'part' => $part->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json('id'))->toBe($part->id));
    });
});
