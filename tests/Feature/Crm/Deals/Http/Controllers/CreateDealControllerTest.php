<?php

declare(strict_types=1);

use App\Crm\Deals\Http\Controllers\CreateDealController;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\Leads\Purpose;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\PartTree\PartTree;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->active()
        ->create();

    $this->user->groups()->attach($this->brokerGroup);
    $this->user->defaultGroup()->associate($this->brokerGroup);
    $this->user->save();

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    actingAs($this->user);
});

describe(CreateDealController::class, function () {
    it('creates a deal for an individual applicant with consumer loan product', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->has('guid')
                ->where('applicationType', ApplicationFormType::Individual->value)
                ->has('status')
                ->where('ownerName', $this->user->name)
                ->where('groupName', $this->brokerGroup->name)
            );

        expect(Application::query()->count())->toBe(1);

        $application = Application::first();
        expect($application)
            ->application_form_type->toBe(ApplicationFormType::Individual)
            ->owner_user_id->toBe($this->user->id);

        $person = $application->people()->first();
        expect($person)
            ->not->toBeNull()
            ->individual_id->toBe($this->individual->id)
            ->first_name->toBe($this->individual->first_name)
            ->middle_name->toBe($this->individual->middle_name)
            ->last_name->toBe($this->individual->last_name)
            ->email->toBe($this->individual->email)
            ->mobile_phone->toBe($this->individual->phone?->value())
            ->date_of_birth->toEqual($this->individual->date_of_birth);
    });

    it('creates a deal for an organisation applicant with business product', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Business->value,
            'productType' => ProductType::ChattelMortgageSSA->value,
            'organisationApplicantId' => $this->organisation->id,
        ])
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->has('guid')
                ->where('applicationType', ApplicationFormType::Business->value)
                ->has('status')
                ->etc()
            );

        expect(Application::query()->count())->toBe(1);

        $application = Application::first();

        $business = $application->businesses()->first();
        expect($business)
            ->not->toBeNull()
            ->organisation_id->toBe($this->organisation->id)
            ->business_legal_name->toBe($this->organisation->legal_name)
            ->registered_business_name->toBe($this->organisation->business_name)
            ->abn_number->toBe($this->organisation->abn)
            ->acn_number->toBe($this->organisation->acn)
            ->kind_id->toBe($this->organisation->kind_id)
            ->trust_type->toBe($this->organisation->trust_type);
    });

    it('creates a commercial deal with an organisation applicant', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Commercial->value,
            'organisationApplicantId' => $this->organisation->id,
        ])
            ->assertCreated();

        expect(Application::query()->count())->toBe(1);

        $application = Application::first();
        expect($application)
            ->application_form_type->toBe(ApplicationFormType::Commercial);

        $business = $application->businesses()->first();
        expect($business)
            ->not->toBeNull()
            ->organisation_id->toBe($this->organisation->id)
            ->business_legal_name->toBe($this->organisation->legal_name)
            ->registered_business_name->toBe($this->organisation->business_name)
            ->abn_number->toBe($this->organisation->abn)
            ->acn_number->toBe($this->organisation->acn);
    });

    it('creates a commercial deal with an individual applicant', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Commercial->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertCreated();

        expect(Application::query()->count())->toBe(1);

        $application = Application::first();
        expect($application)
            ->application_form_type->toBe(ApplicationFormType::Commercial);

        $person = $application->people()->first();
        expect($person)
            ->not->toBeNull()
            ->individual_id->toBe($this->individual->id)
            ->first_name->toBe($this->individual->first_name)
            ->last_name->toBe($this->individual->last_name)
            ->email->toBe($this->individual->email)
            ->mobile_phone->toBe($this->individual->phone?->value())
            ->date_of_birth->toEqual($this->individual->date_of_birth);
    });

    it('creates a deal with lead information', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::WebformContact->value,
                'amount' => 50000,
                'purpose' => Purpose::MotorVehicle->value,
                'notes' => 'Customer wants a new car loan',
            ],
        ])
            ->assertCreated();

        $application = Application::first();
        $lead = $application->leads()->first();

        expect($lead)
            ->source->toBe(Source::WebformContact)
            ->purchase_1_purchase_price->toEqual(50000)
            ->purpose->toBe(Purpose::MotorVehicle)
            ->notes->toBe('Customer wants a new car loan')
            ->loan_type->toBe(LoanType::assetFinance()->value);

        $note = $application->brokerNotes()->first();
        expect($note)
            ->not->toBeNull()
            ->subject->toBe('Deal creation notes')
            ->content->toContain('Customer wants a new car loan')
            ->created_by_id->toEqual($this->user->id);
    });

    it('does not create a broker note when lead notes are not provided', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::WebformContact->value,
                'amount' => 50000,
                'purpose' => Purpose::MotorVehicle->value,
            ],
        ])
            ->assertCreated();

        $application = Application::first();
        expect($application->brokerNotes()->count())->toBe(0);
    });

    it('sets loan type to unsecured when purpose is unsecured', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::WebformContact->value,
                'purpose' => Purpose::Unsecured->value,
            ],
        ])
            ->assertCreated();

        $lead = Application::first()->leads()->first();

        expect($lead)
            ->loan_type->toBe(LoanType::unsecured()->value);
    });

    it('sets loan type to null when no purpose is provided', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertCreated();

        $lead = Application::first()->leads()->first();

        expect($lead)
            ->loan_type->toBeNull();
    });

    it('creates a deal with private introducer referral', function () {
        $introducerGroup = Group::factory()->create();

        $introducerOrganisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        $introducerUser = User::factory()
            ->active()
            ->create();
        $introducerUser->groups()->attach($introducerGroup);

        $introducerSupportUser = User::factory()
            ->active()
            ->create();
        $introducerSupportUser->groups()->attach($introducerGroup);

        $introducerIndividual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create();
        $introducerIndividual->introducerUsers()->attach($introducerUser);

        $introducerSupportIndividual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create();
        $introducerSupportIndividual->introducerUsers()->attach($introducerSupportUser);

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralPrivateIntroducer->value,
                'introducerGroupId' => $introducerGroup->id,
                'introducerUserId' => $introducerUser->id,
                'introducerSupportUserId' => $introducerSupportUser->id,
            ],
        ])
            ->assertCreated();

        $application = Application::first()->refresh();

        expect($application)
            ->referred_by_id->toBe($introducerUser->id)
            ->referred_by_support_id->toBe($introducerSupportUser->id);

        $lead = $application->leads()->first();
        expect($lead)
            ->source->toBe(Source::ReferralPrivateIntroducer)
            ->introducer_business_name->toBe($introducerOrganisation->display_name)
            ->introducer_business_abn->toBe($introducerOrganisation->abn)
            ->introducer_first_name->toBe($introducerIndividual->first_name)
            ->introducer_last_name->toBe($introducerIndividual->last_name);
    });

    it('creates a deal with private introducer referral when no organisation exists', function () {
        $introducerGroup = Group::factory()->create();

        $introducerUser = User::factory()
            ->active()
            ->create();
        $introducerUser->groups()->attach($introducerGroup);

        $introducerIndividual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create();
        $introducerIndividual->introducerUsers()->attach($introducerUser);

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralPrivateIntroducer->value,
                'introducerGroupId' => $introducerGroup->id,
                'introducerUserId' => $introducerUser->id,
            ],
        ])
            ->assertCreated();

        $application = Application::first()->refresh();

        expect($application)
            ->referred_by_id->toBe($introducerUser->id);

        $lead = $application->leads()->first();
        expect($lead)
            ->source->toBe(Source::ReferralPrivateIntroducer)
            ->introducer_business_name->toBe($introducerIndividual->display_name)
            ->introducer_business_abn->toBe($introducerIndividual->abn)
            ->introducer_first_name->toBe($introducerIndividual->first_name)
            ->introducer_last_name->toBe($introducerIndividual->last_name);
    });

    it('creates a deal with private introducer referral when no individual exists', function () {
        $introducerGroup = Group::factory()->create();

        $introducerOrganisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        $introducerUser = User::factory()
            ->active()
            ->create();
        $introducerUser->groups()->attach($introducerGroup);

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralPrivateIntroducer->value,
                'introducerGroupId' => $introducerGroup->id,
                'introducerUserId' => $introducerUser->id,
            ],
        ])
            ->assertCreated();

        $application = Application::first()->refresh();

        expect($application)
            ->referred_by_id->toBe($introducerUser->id);

        $lead = $application->leads()->first();
        expect($lead)
            ->source->toBe(Source::ReferralPrivateIntroducer)
            ->introducer_business_name->toBe($introducerOrganisation->display_name)
            ->introducer_business_abn->toBe($introducerOrganisation->abn)
            ->introducer_first_name->toBe($introducerUser->first_name)
            ->introducer_last_name->toBe($introducerUser->last_name);
    });

    it('creates a deal with private introducer referral falling back to group data', function () {
        $introducerGroup = Group::factory()->create();

        $introducerUser = User::factory()
            ->active()
            ->create();
        $introducerUser->groups()->attach($introducerGroup);

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralPrivateIntroducer->value,
                'introducerGroupId' => $introducerGroup->id,
                'introducerUserId' => $introducerUser->id,
            ],
        ])
            ->assertCreated();

        $application = Application::first()->refresh();

        expect($application)
            ->referred_by_id->toBe($introducerUser->id);

        $lead = $application->leads()->first();
        expect($lead)
            ->source->toBe(Source::ReferralPrivateIntroducer)
            ->introducer_business_name->toBe($introducerGroup->name)
            ->introducer_business_abn->toBe($introducerGroup->abn)
            ->introducer_first_name->toBe($introducerUser->first_name)
            ->introducer_last_name->toBe($introducerUser->last_name);
    });

    it('hydrates entity structure when creating a business application from an organisation', function () {
        $wineBrothers = Organisation::factory()
            ->wineBrothers($this->brokerGroup)
            ->create();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Business->value,
            'productType' => ProductType::ChattelMortgageSSA->value,
            'organisationApplicantId' => $wineBrothers->id,
        ])
            ->assertCreated();

        expect(Application::query()->count())->toBe(1);

        $application = Application::first();
        $business = $application->primaryBusiness();

        expect($business)
            ->not->toBeNull()
            ->organisation_id->toBe($wineBrothers->id);

        $partTree = PartTree::make($application);

        $people = $partTree->people();
        $businesses = $partTree->businesses();

        expect($people->count())->toBe(4);
        expect($businesses->count())->toBe(4);

        expect($people->pluck('first_name')->toArray())
            ->toContain('Judy')
            ->toContain('George')
            ->toContain('Sally')
            ->toContain('Jason');

        expect($businesses->pluck('business_legal_name')->toArray())
            ->toContain('Wine Brothers Pty Ltd')
            ->toContain('Wine Brothers Trust Pty Ltd')
            ->toContain('Grapes Co. Pty Ltd')
            ->toContain('Grapes Pty Ltd');
    });

    it('does not create multiple instances of the same entity when hydrating the role tree', function () {
        $wineBrothers = Organisation::factory()
            ->wineBrothers($this->brokerGroup)
            ->create();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Business->value,
            'productType' => ProductType::ChattelMortgageSSA->value,
            'organisationApplicantId' => Organisation::firstWhere('business_name', 'Wine Brothers Trust')->id,
        ])
            ->assertCreated();

        $application = Application::first();
        $partTree = PartTree::make($application);
        $people = $partTree->people();
        $businesses = $partTree->businesses();

        expect($people->count())->toBe(4);
        expect($businesses->count())->toBe(4);

        expect($people->pluck('first_name')->toArray())
            ->toContain('Judy')
            ->toContain('George')
            ->toContain('Sally')
            ->toContain('Jason');

        expect($businesses->pluck('business_legal_name')->toArray())
            ->toContain('Wine Brothers Pty Ltd')
            ->toContain('Wine Brothers Trust Pty Ltd')
            ->toContain('Grapes Co. Pty Ltd')
            ->toContain('Grapes Pty Ltd');
    });

    it('validates assignTo is required', function () {
        postJson(route('api.v2.deals.store'), [
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['assignTo']);
    });

    it('validates applicationType is required', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['applicationType']);
    });

    it('validates applicationType must be a valid enum value', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => 'invalid-type',
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['applicationType']);
    });

    it('validates productType is required for individual application type', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['productType']);
    });

    it('validates productType must be valid for the application type', function () {
        // ConsumerLoan is not valid for business application type
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Business->value,
            'productType' => ProductType::ConsumerLoan->value,
            'organisationApplicantId' => $this->organisation->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['productType']);
    });

    it('validates isForBusiness is required for individual application type', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['isForBusiness']);
    });

    it('validates either individualApplicantId or organisationApplicantId is required', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individualApplicantId']);
    });

    it('validates individualApplicantId and organisationApplicantId are mutually exclusive', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'organisationApplicantId' => $this->organisation->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individualApplicantId']);
    });

    it('validates individualApplicantId must exist in the broker group', function () {
        $otherGroup = Group::factory()->newcrm()->create();
        $otherIndividual = Individual::factory()
            ->ownedByBrokerGroup($otherGroup)
            ->create();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $otherIndividual->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['individualApplicantId']);
    });

    it('validates organisationApplicantId must exist in the broker group', function () {
        $otherGroup = Group::factory()->newcrm()->create();
        $otherOrganisation = Organisation::factory()
            ->ownedByBrokerGroup($otherGroup)
            ->create();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Business->value,
            'productType' => ProductType::ChattelMortgageSSA->value,
            'organisationApplicantId' => $otherOrganisation->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisationApplicantId']);
    });

    it('validates introducerGroupId is required when source is private introducer', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralPrivateIntroducer->value,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lead.introducerGroupId']);
    });

    it('validates introducerGroupId must exist as a Group', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralPrivateIntroducer->value,
                'introducerGroupId' => 'non-existent-id',
                'introducerUserId' => $this->user->id,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lead.introducerGroupId']);
    });

    it('validates introducerUserId is required when source is private introducer', function () {
        $introducerGroup = Group::factory()->create();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralPrivateIntroducer->value,
                'introducerGroupId' => $introducerGroup->id,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lead.introducerUserId']);
    });

    it('validates introducerUserId must exist as a User', function () {
        $introducerGroup = Group::factory()->create();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralPrivateIntroducer->value,
                'introducerGroupId' => $introducerGroup->id,
                'introducerUserId' => 'non-existent-id',
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lead.introducerUserId']);
    });

    it('validates assignTo user must be accessible', function () {
        $otherGroup = Group::factory()->newcrm()->create();
        $otherUser = User::factory()->active()->create();
        $otherUser->groups()->attach($otherGroup);
        $otherUser->defaultGroup()->associate($otherGroup);
        $otherUser->save();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $otherUser->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['assignTo']);
    });

    it('allows user to create application for themselves', function () {
        // A user can create an application assigned to themselves
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
        ])
            ->assertCreated();
    });

    it('validates introducerGroupId is required when source is AFX', function () {
        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralAssetFinanceExchange->value,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lead.introducerGroupId']);
    });

    it('validates introducerUserId is required when source is AFX', function () {
        $introducerGroup = Group::factory()->afx()->create();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralAssetFinanceExchange->value,
                'introducerGroupId' => $introducerGroup->id,
            ],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lead.introducerUserId']);
    });

    it('creates a deal with AFX introducer referral', function () {
        $introducerGroup = Group::factory()->afx()->create();
        $referralHub = ReferralHub::factory()->for($this->brokerGroup)->create();

        $introducerOrganisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        $introducerUser = User::factory()
            ->active()
            ->create();
        $introducerUser->groups()->attach($introducerGroup);
        $introducerUser->defaultGroup()->associate($introducerGroup);
        $introducerUser->save();

        $introducerIndividual = Individual::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create();
        $introducerIndividual->introducerUsers()->attach($introducerUser);

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralAssetFinanceExchange->value,
                'introducerGroupId' => $introducerGroup->id,
                'introducerUserId' => $introducerUser->id,
            ],
        ])
            ->assertCreated();

        $application = Application::first()->refresh();

        expect($application)
            ->referred_by_id->toBe($introducerUser->id);

        $lead = $application->leads()->first();
        expect($lead)
            ->source->toBe(Source::ReferralAssetFinanceExchange)
            ->introducer_business_name->toBe($introducerOrganisation->display_name)
            ->introducer_business_abn->toBe($introducerOrganisation->abn)
            ->introducer_first_name->toBe($introducerIndividual->first_name)
            ->introducer_last_name->toBe($introducerIndividual->last_name);
    });

    it('creates a deal with AFX introducer referral and auto-creates CRM entities', function () {
        $introducerGroup = Group::factory()->afx()->create();
        $referralHub = ReferralHub::factory()->for($this->brokerGroup)->create();

        $introducerUser = User::factory()
            ->active()
            ->create();
        $introducerUser->groups()->attach($introducerGroup);
        $introducerUser->defaultGroup()->associate($introducerGroup);
        $introducerUser->save();

        postJson(route('api.v2.deals.store'), [
            'assignTo' => $this->user->id,
            'applicationType' => ApplicationFormType::Individual->value,
            'isForBusiness' => false,
            'productType' => ProductType::ConsumerLoan->value,
            'individualApplicantId' => $this->individual->id,
            'lead' => [
                'source' => Source::ReferralAssetFinanceExchange->value,
                'introducerGroupId' => $introducerGroup->id,
                'introducerUserId' => $introducerUser->id,
            ],
        ])
            ->assertCreated();

        // Organisation and Individual should have been auto-created.
        $organisation = $introducerGroup->refresh()->introducerOrganisationForBrokerGroup($this->brokerGroup);
        $individual = $introducerUser->refresh()->introducerIndividualForBrokerGroup($this->brokerGroup);

        expect($organisation)->not->toBeNull();
        expect($individual)->not->toBeNull();

        $application = Application::first()->refresh();
        $lead = $application->leads()->first();

        expect($lead)
            ->source->toBe(Source::ReferralAssetFinanceExchange)
            ->introducer_business_name->toBe($organisation->display_name)
            ->introducer_business_abn->toBe($organisation->abn)
            ->introducer_first_name->toBe($individual->first_name)
            ->introducer_last_name->toBe($individual->last_name)
            ->introducer_email->toBe($introducerUser->email);
    });
});
