<?php

declare(strict_types=1);

use App\ApplicationForms\RoleTree\Controllers\GetNodeController;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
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

    it('returns null for fact find person node data on a commercial application', function () {
        $application = Application::factory()
            ->commercialLending()
            ->withLoan()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        $part = AddApplicationPart::make($application)
            ->add(Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Part::applicant())
            ->save();

        AddApplicationPart::make($application)
            ->add(Person::factory()->create(['first_name' => 'John', 'middle_name' => null, 'last_name' => 'Doe']))
            ->to($part->child)
            ->as(Part::director())
            ->save();

        getJson(
            route('api.v2.applications.forms.role-tree.show', [
                'application' => $application->guid,
                'part' => $part->id,
            ]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response->json())
                ->id->toBe($part->id)
                ->children->{0}->entity->name->toBe('John Doe')
                ->children->{0}->entity->privacyStatus->toBe(IndividualDetailsStatus::NotSigned->value)
                ->children->{0}->entity->factFindStatus->toBeNull()
                ->children->{0}->entity->brokerAcknowledgementStatus->toBe(IndividualDetailsStatus::NotSent->value)
            );
    });
});
