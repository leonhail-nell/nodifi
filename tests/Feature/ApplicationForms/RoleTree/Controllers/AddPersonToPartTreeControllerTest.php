<?php

declare(strict_types=1);

use App\ApplicationForms\RoleTree\Controllers\AddPersonToRoleTreeController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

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

describe(AddPersonToRoleTreeController::class, function () {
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

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-person', [
                'application' => $notYourApplication->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Person::individual(),
                'partKindId' => Kinds\Part::director(),
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('adds a new person to the role tree', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-person', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Person::individual(),
                'partKindId' => Kinds\Part::director(),
                'personalDetails' => [
                    'firstName' => 'Happy',
                    'address' => [
                        'streetNumber' => '123',
                        'streetName' => 'Fake',
                        'streetType' => 'Street',
                    ],
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($applicant->childParts)->toHaveCount(1);

        expect($applicant->childParts[0])
            ->kind_type->toBe(Kinds\Part::director());

        expect($applicant->childParts[0]->child)
            ->kind_type->toBe(Kinds\Person::individual())
            ->first_name->toBe('Happy')
            ->last_name->toBeNull
            ->current_occupancy->isCurrent()->toBeTrue()
            ->current_occupancy->address->fullAddress()->toBe('123 Fake Street');
    });

    it('adds an existing person to the role tree', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->application->people()->save($person = Person::factory()->create([
            'last_name' => 'Prefect',
        ]));

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-person', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'personId' => $person->id,
                'kindId' => Kinds\Person::individual(),
                'partKindId' => Kinds\Part::director(),
                'personalDetails' => [
                    'firstName' => 'Happy',
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($applicant->childParts)->toHaveCount(1);

        expect($applicant->childParts[0])
            ->kind_type->toBe(Kinds\Part::director());

        expect($applicant->childParts[0]->child)
            ->id->toBe($person->id)
            ->kind_type->toBe(Kinds\Person::individual())
            ->first_name->toBe('Happy')
            ->last_name->toBe('Prefect');
    });

    it('fails if an invalid person is supplied', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-person', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'personId' => '123',
                'kindId' => Kinds\Person::individual(),
                'partKindId' => Kinds\Part::director(),
                'personalDetails' => [
                    'firstName' => 'Happy',
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('personId');
    });

    it('fails if selectExisting is true and no person is provided', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-person', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'kindId' => Kinds\Person::individual(),
                'partKindId' => Kinds\Part::director(),
                'personalDetails' => [
                    'firstName' => 'Happy',
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('personId');
    });

    it('updates the existing occupancy and address', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->application->people()->save($person = Person::factory()->withCurrentOccupancy()->create());

        $occupancy = $person->occupancies->first->isCurrent();

        $address = $person->current_address;

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-person', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'personId' => $person->id,
                'kindId' => Kinds\Person::individual(),
                'partKindId' => Kinds\Part::director(),
                'personalDetails' => [
                    'address' => [
                        'streetName' => 'Super Duper',
                    ],
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($applicant->childParts)->toHaveCount(1);

        expect($applicant->childParts[0])
            ->kind_type->toBe(Kinds\Part::director());

        expect($applicant->childParts[0]->child->occupancies)->toHaveCount(1);
        $occupancyFromPartTree = $applicant->childParts[0]->child->occupancies->first->isCurrent();
        expect($occupancyFromPartTree)
            ->id->toBe($occupancy->id)
            ->address->id->toBe($address->id)
            ->address->street_name->toBe('Super Duper');
    });

    it('does not create an address if one is not provided', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-person', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Person::individual(),
                'partKindId' => Kinds\Part::director(),
                'personalDetails' => [
                    'firstName' => 'Happy',
                    'address' => [
                        'streetNumber' => '',
                        'streetName' => '',
                        'streetType' => '',
                    ],
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        $person = $applicant->childParts->first()->child;
        expect($person->occupancies)->toBeEmpty();
    });
});
