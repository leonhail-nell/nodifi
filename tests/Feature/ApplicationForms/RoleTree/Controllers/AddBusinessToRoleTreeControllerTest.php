<?php

declare(strict_types=1);

use App\ApplicationForms\RoleTree\Controllers\AddBusinessToRoleTreeController;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Calculators\Enums\CalculatorType;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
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

describe(AddBusinessToRoleTreeController::class, function () {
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
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $notYourApplication->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Business::trust(),
                'trustType' => TrustType::UnitTrust->value,
                'partKindId' => Kinds\Part::director(),
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('adds a new business to the role tree', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Business::trust()->value,
                'trustType' => TrustType::UnitTrust->value,
                'partKindId' => Kinds\Part::partner()->value,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($applicant->childParts)
            ->toHaveCount(1)
            ->and($applicant->childParts->first())
            ->kind_type->toBe(Kinds\Part::partner())
            ->child->kind_type->toBe(Kinds\Business::trust());

        Event::assertDispatched(
            fn (BusinessAddedToRoleTree $event) => $event->business->kind_id === Kinds\Business::trust()->value
        );
    });

    it('adds an existing business to the role tree', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->application->businesses()->save($business = Business::factory()->create());

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'businessId' => $business->id,
                'kindId' => Kinds\Business::company(),
                'partKindId' => Kinds\Part::trustee(),
                'website' => 'myfirstbusiness.geocities.com',
                'legalEntityName' => 'My First Business pty. ltd.',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($applicant->childParts)
            ->toHaveCount(1)
            ->and($applicant->childParts->first())
            ->kind_type->toBe(Kinds\Part::trustee())
            ->child->id->toBe($business->id)
            ->child->kind_type->toBe(Kinds\Business::company())
            ->child->website->toBe('myfirstbusiness.geocities.com')
            ->child->business_legal_name->toBe('My First Business pty. ltd.');

        Event::assertDispatched(
            fn (BusinessAddedToRoleTree $event) => $event->business->is($business)
        );
    });

    it('creates a financial scorecard record when adding a new business to the role tree', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $response = postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Business::trust()->value,
                'trustType' => TrustType::DiscretionaryTrust->value,
                'partKindId' => Kinds\Part::partner()->value,
            ],
            headers: $this->authenticateAsActor()
        )->assertCreated();

        expect(Business::withCount([
            'calculators' => fn (Builder $query) => $query->has('analysis')->financialScorecards(),
        ])->where('id', $response->json('entity.id'))->value('calculators_count'))->toBe(1);
    });

    it('creates a financial scorecard record when adding an existing business to the role tree', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->application->businesses()->save($business = Business::factory()->create());

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'businessId' => $business->id,
                'kindId' => Kinds\Business::company(),
                'partKindId' => Kinds\Part::trustee(),
                'website' => 'myfirstbusiness.geocities.com',
                'legalEntityName' => 'My First Business pty. ltd.',
            ],
            headers: $this->authenticateAsActor()
        )->assertCreated();

        expect($business->loadCount([
            'calculators' => fn (Builder $query) => $query->financialScorecards()->has('analysis'),
        ]))->calculators_count->toBe(1);
    });

    it('does not create a financial scorecard record when adding an existing business to the role tree that already has one', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->application->businesses()->save($business = Business::factory()->create());

        $calculator = $business->calculators()->create([
            'application_id' => $this->application->id,
            'type' => CalculatorType::FinancialScorecard,
        ]);

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'businessId' => $business->id,
                'kindId' => Kinds\Business::company(),
                'partKindId' => Kinds\Part::trustee(),
                'website' => 'myfirstbusiness.geocities.com',
                'legalEntityName' => 'My First Business pty. ltd.',
            ],
            headers: $this->authenticateAsActor()
        )->assertCreated();

        expect($business->calculators()->financialScorecards()->has('analysis')->get())
            ->count()->toBe(1)
            ->first()->id->toBe($calculator->id);
    });

    it('fails if an invalid business is supplied', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'businessId' => '555',
                'kindId' => Kinds\Business::company(),
                'partKindId' => Kinds\Part::trustee(),
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        Event::assertNotDispatched(BusinessAddedToRoleTree::class);
    });

    it('fails if selectExisting is true and no business is provided', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'kindId' => Kinds\Business::company(),
                'partKindId' => Kinds\Part::trustee(),
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        Event::assertNotDispatched(BusinessAddedToRoleTree::class);
    });

    it('updates the existing address', function () {
        $applicantPart = AddApplicationPart::make($this->application)
            ->add($applicant = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->application->businesses()->save($business = Business::factory()->withAddress()->create());

        $address = $business->current_address;

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => true,
                'businessId' => $business->id,
                'kindId' => Kinds\Business::company(),
                'partKindId' => Kinds\Part::trustee(),
                'address' => [
                    'streetName' => 'Super Duper',
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($applicant->childParts)->toHaveCount(1);

        expect($applicant->childParts[0])
            ->kind_type->toBe(Kinds\Part::trustee());

        expect($applicant->childParts[0]->child->addresses)->toHaveCount(1);
        $occupancyFromPartTree = $applicant->childParts[0]->child->current_address;
        expect($occupancyFromPartTree)
            ->id->toBe($address->id)
            ->street_name->toBe('Super Duper');
    });

    it('fails with invalid dates', function () {
        Date::setTestNow('2026-06-05');

        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Business::trust(),
                'trustType' => TrustType::UnitTrust->value,
                'partKindId' => Kinds\Part::partner(),
                'abnRegistrationDate' => '2026-06-06',
                'gstRegistrationDate' => '2026-06-06',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'abnRegistrationDate',
                'gstRegistrationDate'
            );
    });

    it('does not require a trust type when adding trust', function () {
        Date::setTestNow('2026-06-05');

        $applicantPart = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create([
                'trust_type' => TrustType::DiscretionaryTrust,
            ]))
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.nodes.store-business', [
                'application' => $this->application->guid,
                'part' => $applicantPart->id,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Business::trust(),
                'partKindId' => Kinds\Part::partner(),
                'trustType' => null,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($applicantPart->child->childParts->first()->child)
            ->trust_type->toBeNull();
    });
});
