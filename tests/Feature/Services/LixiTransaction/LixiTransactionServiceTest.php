<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\MyCRM\RequestHeader;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Events\Lead\Created;
use App\Events\Services\TriggeredService;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('Services', 'Lixi');

beforeEach(function () {
    Bus::fake([
        CreateFoldersForApplication::class,
    ]);
});

it('can ingest a lixi package', function () {
    Event::fake(TriggeredService::class);

    Str::createUuidsUsing(fn () => 'the-uuid-is-unique');

    /** @var \App\User $actor */
    Passport::actingAs($actor = $this->resolveActor('admin'));
    $actor->userSetting->update(['attach_to_users_on_applications_created' => 1]);
    $actor->load('groups');

    /** @var \App\User $user */
    $user = User::factory()->active()->create();
    $user->groups()->attach($actor->groups->first()->getKey());

    /** @var \App\User $owner */
    $owner = User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ]);
    $owner->groups()->attach($actor->groups->first()->getKey());

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
            'groups' => [
                'id' => $user->groups->first()->getKey(),
            ],
            'users' => [
                'id' => $user->getKey(),
            ],
        ])
        ->assertCreated();

    tap(
        Application::with('owner.groups')->firstWhere('guid', $response->json('application.guid')),
        function (Application $application) use ($actor, $user, $owner) {
            expect($application->source_external_reference)->toBe('Lixi-the-uuid-is-unique (LoanScenario-2521439-)');
            expect($application->owner->is($owner))->toBeTrue();
            expect($application->group->is($owner->groups->first()))->toBeTrue();

            expect($application->users()->where('user_id', $user->getKey())->count())->toBe(1);
            expect($application->users()->where('user_id', $owner->getKey())->count())->toBe(1);
            expect($application->users()->where('user_id', $actor->getKey())->count())->toBe(1);
        }
    );

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
        return $event->eventName === 'run.lixiTransaction';
    });

    Str::createUuidsNormally();
});

it('sets the target correctly', function (
    string $fixture,
    callable $destructor,
    ?string $target,
    array $applicationFields,
) {
    Storage::fake();
    Event::fake(TriggeredService::class);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $lixi = $destructor($this->fixture($fixture));

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $lixi,
            'loans' => [
            ],
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ]);

    $application = Application::first();

    expect($application->target)->toEqual($target);

    expect($application->hybrid_tnf)->toEqual(data_get($applicationFields, 'hybrid_tnf'));
    expect($application->tnf)->toEqual(data_get($applicationFields, 'tnf'));
})->with('sourceExternalReferenceProvider');

it('only attaches the request user if the setting is enabled', function () {
    Event::fake(TriggeredService::class);

    /** @var \App\User $actor */
    Passport::actingAs($actor = $this->resolveActor('admin'));
    $actor->userSetting->update(['attach_to_users_on_applications_created' => 0]);
    $actor->load('groups');

    /** @var \App\User $user */
    $user = User::factory()->active()->create();
    $user->groups()->attach($actor->groups->first()->getKey());

    User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ])->groups()->attach($actor->groups->first());

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
            'groups' => [
                'id' => $user->groups->first()->getKey(),
            ],
            'users' => [
                'id' => $user->getKey(),
            ],
        ])
        ->assertCreated();

    tap(
        Application::with('owner.groups')->firstWhere('guid', $response->json('application.guid')),
        function (Application $application) use ($actor) {
            expect($application->users()->where('user_id', $actor->getKey())->count())->toBe(0);
        }
    );

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
        return $event->eventName === 'run.lixiTransaction';
    });
});

it('defaults to consumer asset finance when loan type is not specified', function () {
    /** @var \App\User $actor */
    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->load('groups');
    });

    $owner = tap(User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->first()));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521440'),
            'groups' => [
                'id' => $actor->groups->first()->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    $application = Application::with('loan', 'owner')->firstWhere('guid', $response->json('application.guid'));

    tap($application, function (Application $application) use ($owner) {
        expect($owner->is($application->owner))->toBeTrue();
        expect($application->loan->loan_type)->toBe(LoanType::assetFinance()->value);
        expect($application->loan->kind_id)->toBe(LoanKind::individual()->value);
    });
});

it('returns the nodifi cloud url for a valid package on creation', function () {
    Storage::fake();

    Config::set([
        'app.nodifi_cloud_protocol' => 'https',
        'app.nodifi_cloud_domain' => 'nodificloud.test',
    ]);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->save(Group::make()->forceFill([
            'name' => 'My Group',
            'slug' => 'my-group',
            'can_own_applications' => 1,
        ]));

        $actor->load('groups');
    });

    User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ])->groups()->attach($actor->groups->first());

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521440'),
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    $guid = $response->json('application.guid');

    expect($response->json('links.self'))->toBe("https://nodifi.nodificloud.test/my-group/applications/b2b-landing?app={$guid}");
});

it('creates an empty people record if no person applicant resources exist', function () {
    /** @var \App\User $actor */
    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->load('groups');
    });

    User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ])->groups()->attach($actor->groups->first());

    $fixture = tap($this->fixture('lixi/package/mycrm-2521440'), function (array &$fixture) {
        Arr::forget($fixture, 'Package.Content.Application.PersonApplicant');
    });

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $fixture,
            'groups' => [
                'id' => $actor->groups->first()->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertJsonValidationErrors([
            'lixi.Package.Content.Application.Applicant' => 'Unable to determine loan applicant from package content.',
        ]);

    assertDatabaseCount(Application::class, 0);
    assertDatabaseCount(Lead::class, 0);
    assertDatabaseCount(Loan::class, 0);
});

it('creates an application resource for a valid package', function () {
    Storage::fake();
    Event::fake(TriggeredService::class);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    $owner = tap(User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521440'),
            'loans' => [
                'kind' => '2-6',
                'type' => 'Asset Finance',
                'product' => 'Consumer Asset',
            ],
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    /** @var \App\Models\Application\Application $application */
    $application = Application::with([
        'owner',
        'users',
        'group',
        'loan',
        'calculation',
        'addresses',
        'people',
        'businesses',
        'liabilities',
        'assets',
        'incomes',
        'expenses',
        'occupancies',
    ])->firstWhere('guid', $response->json('application.guid'));

    expect($application)->not->toBeNull();

    expect($application->owner->is($owner))->toBeTrue();
    expect($application->group->is($owner->groups->firstWhere('name', 'My Group')))->toBeTrue();

    expect($application->users->contains('id', $actor->getKey()))->toBeTrue();

    expect($application->loan)->not->toBeNull();
    expect($application->loan->kind_id)->toBe('2-6');
    expect($application->loan->loan_type)->toBe('Asset Finance');

    expect($application->loan)->not->toBeNull();

    expect($application->calculation)->not->toBeNull();
    EnumAssertions::assertSameEnum(ApplicationType::consumerIndividual(), $application->calculation->application_type);

    expect($application->addresses->count())->toBe(10);
    expect($application->people->count())->toBe(1);
    expect($application->businesses->count())->toBe(0);
    expect($application->liabilities->count())->toBe(0);
    expect($application->assets->count())->toBe(14);
    expect($application->incomes->count())->toBe(3);
    expect($application->expenses->count())->toBe(1);
    expect($application->occupancies->count())->toBe(1);
    expect($application->users->count())->toBe(2);
    expect($application->hybrid_tnf)->toBeNull();

    expect($application->leads()->doesntExist())->toBeTrue();

    Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
});

it('identifies a tick n flick application', function () {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    $owner = tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521440-tnf'),
            'loans' => [
                'application_type' => 'Consumer - Individual - Non Borrowing Spouse',
            ],
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    /** @var \App\Models\Application\Application $application */
    $application = Application::query()
        ->with('owner', 'users', 'group', 'loan', 'calculation', 'addresses', 'people', 'businesses', 'liabilities', 'assets', 'incomes', 'expenses', 'occupancies')
        ->firstWhere('guid', $response->json('application.guid'));

    expect($application)->not->toBeNull();

    expect($application->owner->is($owner))->toBeTrue();
    expect($application->group->is($owner->groups->firstWhere('name', 'My Group')))->toBeTrue();

    expect($application->users->contains('id', $actor->getKey()))->toBeTrue();

    expect($application->loan)->not->toBeNull();

    expect($application->calculation)->toBeNull();

    expect($application->addresses->count())->toBe(10);
    expect($application->people->count())->toBe(1);
    expect($application->businesses->count())->toBe(0);
    expect($application->liabilities->count())->toBe(0);
    expect($application->assets->count())->toBe(14);
    expect($application->incomes->count())->toBe(3);
    expect($application->expenses->count())->toBe(1);
    expect($application->occupancies->count())->toBe(1);
    expect($application->users->count())->toBe(2);
    expect($application->hybrid_tnf)->toBeNull();

    expect(Lead::where([
        'application_id' => $application->id,
        'form' => Form::myCrmTickFlick(),
        'form_version' => 1,
        'application_type' => 'Consumer - Individual - Non Borrowing Spouse',
        'loan_type' => 'Asset Finance',
        'finance_for_business_purposes' => 'No',
        'person_1_first_name' => 'Kick',
        'person_1_middle_name' => null,
        'person_1_last_name' => 'Butt',
        'person_1_email' => 'elliot.bloem+2@nodifi.com.au',
        'person_1_mobile' => '0419845874',
        'person_1_other_phone' => null,
        'person_1_part' => Part::applicant()->value,
        'purchase_1_purchase_price' => 15000,
    ])->whereNotNull('notes')->exists())->toBeTrue();

    Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");

    Event::assertDispatched(Created::class, fn (Created $event) => $event->application->is($application));
});

it('identifies a tick n flick company application', function () {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    $owner = tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    /** @var \App\Models\Application\Application $application */
    $application = Application::query()
        ->with('owner', 'users', 'group', 'loan', 'calculation', 'addresses', 'people', 'businesses', 'liabilities', 'assets', 'incomes', 'expenses', 'occupancies')
        ->firstWhere('guid', $response->json('application.guid'));

    expect($application)->not->toBeNull();

    expect($application->owner->is($owner))->toBeTrue();
    expect($application->group->is($owner->groups->firstWhere('name', 'My Group')))->toBeTrue();

    expect($application->users->contains('id', $actor->getKey()))->toBeTrue();

    expect($application->loan)->not->toBeNull();

    expect($application->calculation)->toBeNull();

    expect($application->addresses)->toHaveCount(5);
    expect($application->people)->toHaveCount(0);
    expect($application->businesses)->toHaveCount(1);
    expect($application->liabilities)->toHaveCount(6);
    expect($application->assets)->toHaveCount(11);
    expect($application->incomes)->toHaveCount(2);
    expect($application->expenses)->toHaveCount(6);
    expect($application->occupancies)->toHaveCount(0);
    expect($application->users)->toHaveCount(2);
    expect($application->parts)->toHaveCount(1);
    expect($application->hybrid_tnf)->toBeNull();

    $this->assertDatabaseHas(Lead::class, [
        'application_id' => $application->id,
        'form' => Form::myCrmTickFlick(),
        'form_version' => 1,
        'application_type' => 'Commercial - Company',
        'loan_type' => 'Asset Finance',
        'finance_for_business_purposes' => 'Yes',
        'person_1_first_name' => 'Froid',
        'person_1_middle_name' => null,
        'person_1_last_name' => 'Miayo',
        'person_1_email' => 'company.1@nodifi.com.au',
        'person_1_mobile' => null,
        'person_1_other_phone' => '0400000000',
        'person_1_part' => Part::director()->value,
        'purchase_1_purchase_price' => null,
        'notes' => 'Business Application: Company 1',
    ]);

    Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");

    Event::assertDispatched(Created::class, fn (Created $event) => $event->application->is($application));
});

it('preferences tick n flick when introducer and loan writer are present', function () {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    $owner = tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    tap(User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $lixi = $this->fixture('lixi/package/mycrm-2521440-tnf');

    Arr::set($lixi, 'Package.Content.Application.SalesChannel.LoanWriter', [
        'Contact' => [
            '@Email' => 'chris.sims@nodifi.test',
        ],
    ]);

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $lixi,
            'loans' => [
            ],
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    /** @var \App\Models\Application\Application $application */
    $application = Application::query()
        ->with('owner', 'users', 'group', 'loan', 'calculation', 'addresses', 'people', 'businesses', 'liabilities', 'assets', 'incomes', 'expenses', 'occupancies')
        ->firstWhere('guid', $response->json('application.guid'));

    expect($application)->not->toBeNull();

    expect($application->owner->is($owner))->toBeTrue();
    expect($application->hybrid_tnf)->toBeNull();

    Event::assertDispatched(Created::class, fn (Created $event) => $event->application->is($application));
});

it('requires one of loan writer or introducer', function () {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    tap(User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $lixi = $this->fixture('lixi/package/mycrm-2521440-tnf');

    Arr::forget($lixi, 'Package.Content.Application.SalesChannel.Introducer');

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $lixi,
            'loans' => [
            ],
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertJsonValidationErrors([
            'lixi.Package.Content.Application.SalesChannel.LoanWriter',
            'lixi.Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email',
            'lixi.Package.Content.Application.SalesChannel.Introducer',
            'lixi.Package.Content.Application.SalesChannel.Introducer.@IntroducerID',
        ]);

    $this->assertDatabaseCount(Application::class, 0);

    Event::assertNotDispatched(Created::class);
});

it('requires a valid person applicant is specified', function (callable $destructor, string $errorKey) {
    Storage::fake();
    Event::fake(TriggeredService::class);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $lixi = $destructor($this->fixture('lixi/package/mycrm-2521440-tnf'));

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $lixi,
            'loans' => [
            ],
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertJsonValidationErrors($errorKey);

    $this->assertDatabaseCount('application_user', 0);
    $this->assertDatabaseCount(Application::class, 0);
})->with('missingPersonApplicantLeadDetailsProvider');

it('requires a valid company applicant is specified', function (callable $destructor, string $errorKey) {
    Storage::fake();
    Event::fake(TriggeredService::class);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $lixi = $destructor($this->fixture('lixi/package/mycrm-2521439-tnf-company'));

    // No person applicant for company applications
    Arr::set($lixi, 'Package.Content.Application.PersonApplicant', []);

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $lixi,
            'loans' => [
            ],
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertJsonValidationErrors($errorKey);

    $this->assertDatabaseCount('application_user', 0);
    $this->assertDatabaseCount(Application::class, 0);
})->with('missingCompanyApplicantLeadDetailsProvider');

it('requires a valid trust applicant is specified', function (callable $destructor, string $errorKey) {
    Storage::fake();
    Event::fake(TriggeredService::class);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $lixi = $destructor($this->fixture('lixi/package/mycrm-2521447'));

    // No person or company applicants for trust applications
    Arr::set($lixi, 'Package.Content.Application.CompanyApplicant', []);
    Arr::set($lixi, 'Package.Content.Application.PersonApplicant', []);

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $lixi,
            'loans' => [
            ],
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertJsonValidationErrors($errorKey);

    $this->assertDatabaseCount('application_user', 0);
    $this->assertDatabaseCount(Application::class, 0);
})->with('missingTrustApplicantLeadDetailsProvider');

it('correctly sets the part when application is company', function () {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ])
        ->assertCreated();

    /** @var \App\Models\Application\Application $application */
    $application = Application::query()
        ->with('owner', 'users', 'group', 'loan', 'calculation', 'addresses', 'people', 'businesses', 'liabilities', 'assets', 'incomes', 'expenses', 'occupancies')
        ->firstWhere('guid', $response->json('application.guid'));

    expect($application)->not->toBeNull();

    expect($application->businesses->count())->toBe(1);
    expect($application->parts->count())->toBe(1);
    expect($application->lead->person_1_part)->toBe(Part::director()->value);
});

it('assigns a referral hub referral to that hub', function () {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $referralHubGroup = Group::factory()->create();
    $groupAppManager = User::factory()->groupAppManager()->create([
        'default_group_id' => $referralHubGroup->id,
    ]);
    $referralHubGroup->users()->attach($groupAppManager);
    $hub = ReferralHub::factory()->create([
        'group_id' => $referralHubGroup->id,
    ]);

    $submittingGroup = Group::factory()->create([
        'name' => 'Submitting Group',
        'can_own_applications' => true,
    ]);

    $submittingUser = tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($submittingGroup));

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'groups' => [
                'id' => $submittingGroup->id,
            ],
            'users' => [
                'id' => $submittingUser->id,
            ],
            'referralHubId' => $hub->id,
        ])->assertCreated();

    $application = Application::firstWhere('guid', $response->json('application.guid'));

    expect($application)->not->toBeNull()
        ->group->id->toBe($referralHubGroup->id)
        ->owner->id->toBe($groupAppManager->id)
        ->referred_by_id->toBe($submittingUser->id);
});

it('will assign the correct referral type to the lead when coming from MyCRM', function (?int $referralTypeId, string $form) {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $referralHubGroup = Group::factory()->create();
    $groupAppManager = User::factory()->groupAppManager()->create([
        'default_group_id' => $referralHubGroup->id,
    ]);
    $referralHubGroup->users()->attach($groupAppManager);
    $hub = ReferralHub::factory()->create([
        'group_id' => $referralHubGroup->id,
    ]);

    $submittingGroup = Group::factory()->create([
        'name' => 'Submitting Group',
        'can_own_applications' => true,
    ]);

    $submittingUser = tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($submittingGroup));

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'groups' => [
                'id' => $submittingGroup->id,
            ],
            'users' => [
                'id' => $submittingUser->id,
            ],
            'referralHubId' => $hub->id,
            'referralTypeId' => $referralTypeId,
        ])->assertCreated();

    $application = Application::firstWhere('guid', $response->json('application.guid'));

    expect($application)->not->toBeNull()
        ->group->id->toBe($referralHubGroup->id)
        ->owner->id->toBe($groupAppManager->id)
        ->referred_by_id->toBe($submittingUser->id)
        ->referred_to_id->toBe($hub->id)
        ->and($application->leads()->first())->not->toBeNull()
        ->form->value->toBe($form);
})->with([
    'Tick Flick' => [1, 'MyCRM Tick Flick'],
    'Hybrid' => [2, 'MyCRM Hybrid'],
    'Co-Pilot' => [3, 'MyCRM Co-Pilot'],
    'Default' => [null, 'MyCRM Tick Flick'],
]);

it('will create a co-pilot correctly from MyCRM', function () {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $referralHubGroup = Group::factory()->create();
    $groupAppManager = User::factory()->groupAppManager()->create([
        'default_group_id' => $referralHubGroup->id,
    ]);
    $referralHubGroup->users()->attach($groupAppManager);
    $hub = ReferralHub::factory()->create([
        'group_id' => $referralHubGroup->id,
        'trigger_assister_submission' => true,
    ]);

    $submittingGroup = Group::factory()->create([
        'name' => 'Submitting Group',
        'can_own_applications' => true,
    ]);

    $submittingUser = tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($submittingGroup));

    Passport::actingAs($this->resolveActor('admin'));

    $response = $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'groups' => [
                'id' => $submittingGroup->id,
            ],
            'users' => [
                'id' => $submittingUser->id,
            ],
            'referralHubId' => $hub->id,
            'referralTypeId' => 3,
        ])->assertCreated();

    $application = Application::firstWhere('guid', $response->json('application.guid'));

    expect($application)->not->toBeNull()
        ->group->id->toBe($submittingGroup->id)
        ->owner->id->toBe($submittingUser->id)
        ->referred_by_id->toBe($submittingUser->id)
        ->referred_to_id->toBe($hub->id)
        ->hybrid_tnf->toBe(0)
        ->and($application->leads()->first())
        ->not->toBeNull()
        ->form->value->toBe(Form::myCrmCoPilot()->value);
});

it('will create a commercial lending application', function () {
    Storage::fake();
    Event::fake(TriggeredService::class);

    $actor = tap($this->resolveActor('admin'), function (User $actor) {
        Passport::actingAs($actor);

        $actor->groups()->create([
            'name' => 'My Group',
            'can_own_applications' => 1,
        ]);

        $actor->load('groups');
    });

    $owner = tap(User::factory()->active()->create([
        'email' => 'commercial.lending@nodifi.test',
    ]), fn (User $user) => $user->groups()->attach($actor->groups->firstWhere('name', 'My Group')));

    $response = postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/engagement-12350-commercial-lending'),
            'groups' => [
                'id' => $actor->groups->firstWhere('name', 'My Group')->getKey(),
            ],
            'users' => [
                'id' => $actor->getKey(),
            ],
        ],
        headers: [
            RequestHeader::NodifiApplicationType->value => ApplicationType::commercialLending()->value,
        ],
    )->assertCreated();

    /** @var \App\Models\Application\Application $application */
    $application = Application::with([
        'owner',
        'users',
        'group',
        'loan',
        'calculation',
        'calculators',
        'creditPapers',
        'addresses',
        'people',
        'businesses',
        'liabilities',
        'assets',
        'incomes',
        'expenses',
        'occupancies',
    ])->firstWhere('guid', $response->json('application.guid'));

    expect($application)
        ->not->toBeNull()
        ->owner->is($owner)->toBeTrue()
        ->group->is($owner->groups->firstWhere('name', 'My Group'))->toBeTrue()
        ->users->contains('id', $actor->getKey())->toBeTrue()
        ->loan->not->toBeNull()
        ->loan->kind_id->toBe(LoanKind::company()->value)
        ->loan->loan_type->toBe(LoanType::unknown()->value);
});

it('will throw a validation error if a non-expected referral type id is provided', function () {
    Storage::fake();
    Event::fake([
        TriggeredService::class,
        Created::class,
    ]);

    $referralHubGroup = Group::factory()->create();
    $groupAppManager = User::factory()->groupAppManager()->create([
        'default_group_id' => $referralHubGroup->id,
    ]);
    $referralHubGroup->users()->attach($groupAppManager);
    $hub = ReferralHub::factory()->create([
        'group_id' => $referralHubGroup->id,
    ]);

    $submittingGroup = Group::factory()->create([
        'name' => 'Submitting Group',
        'can_own_applications' => true,
    ]);

    $submittingUser = tap(User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]), fn (User $user) => $user->groups()->attach($submittingGroup));

    Passport::actingAs($this->resolveActor('admin'));

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'groups' => [
                'id' => $submittingGroup->id,
            ],
            'users' => [
                'id' => $submittingUser->id,
            ],
            'referralHubId' => $hub->id,
            'referralTypeId' => 32,
        ])->assertUnprocessable();
});

it('will throw a validation error for invalid loans.loanType', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]);

    $group = Group::factory()->create([
        'can_own_applications' => true,
    ]);

    $this
        ->postJson(route('run-service', 'lixi-transaction'), [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'loans' => [
                'loanType' => 'This is invalid',
            ],
            'groups' => [
                'id' => $group->id,
            ],
            'users' => [
                'id' => $user->id,
            ],
        ])
        ->assertJson(fn (AssertableJson $json) => $json->has(
            'errors',
            fn (AssertableJson $json) => $json->has('loans.loanType')->etc()
        ))
        ->assertUnprocessable();

    assertDatabaseCount(Application::class, 0);
});

it('allows null loan type', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]);

    $group = Group::factory()->create([
        'can_own_applications' => true,
    ]);

    $this->postJson(route('run-service', 'lixi-transaction'), [
        'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
        'loans' => [
            'loanType' => null,
        ],
        'groups' => [
            'id' => $group->id,
        ],
        'users' => [
            'id' => $user->id,
        ],
    ])->assertCreated();
});

it('allows valid referral types', function (ReferralHubLoanType $type) {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]);

    $group = Group::factory()->create([
        'can_own_applications' => true,
    ]);

    $this->postJson(route('run-service', 'lixi-transaction'), [
        'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
        'loans' => [
            'loanType' => $type->name,
        ],
        'groups' => [
            'id' => $group->id,
        ],
        'users' => [
            'id' => $user->id,
        ],
    ])->assertCreated();
})->with([
    'Business Funding' => [ReferralHubLoanType::BusinessFunding],
    'Commercial Asset' => [ReferralHubLoanType::CommercialAsset],
    'Consumer Asset' => [ReferralHubLoanType::ConsumerAsset],
    'Novated Lease' => [ReferralHubLoanType::NovatedLease],
    'Personal Loan' => [ReferralHubLoanType::PersonalLoan],
]);

it('supports passing mycrm user id via header', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
        'mycrm_id' => 91827,
    ]);

    $group = $user->groups()->create([
        'name' => 'MyCrm Test Group',
        'can_own_applications' => true,
    ]);

    $this->postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'groups' => [
                'id' => $group->id,
            ],
        ],
        headers: [
            RequestHeader::MyCrmUserIdentifier->value => $user->mycrm_id,
        ])->assertCreated();

    assertDatabaseHas(Application::class, [
        'owner_user_id' => $user->id,
        'group_id' => $group->id,
    ]);
});

it('handles invalid mycrm user id passed via header', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
        'mycrm_id' => 91827,
    ]);

    $group = $user->groups()->create([
        'name' => 'MyCrm Test Group',
        'can_own_applications' => true,
    ]);

    $this->postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'groups' => [
                'id' => $group->id,
            ],
        ],
        headers: [
            RequestHeader::MyCrmUserIdentifier->value => 123,
        ])->assertJsonValidationErrors('users.id');

    assertDatabaseEmpty(Application::class);
});

it('supports passing mycrm org id via header', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]);

    $group = $user->groups()->create([
        'name' => 'MyCrm Test Group',
        'can_own_applications' => true,
        'mycrm_id' => 74892,
    ]);

    $this->postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'users' => [
                'id' => $user->id,
            ],
        ],
        headers: [
            RequestHeader::MyCrmOrgIdentifier->value => $group->mycrm_id,
        ])->assertCreated();

    assertDatabaseHas(Application::class, [
        'owner_user_id' => $user->id,
        'group_id' => $group->id,
    ]);
});

it('handles invalid mycrm group id passed via header', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
    ]);

    $user->groups()->create([
        'name' => 'MyCrm Test Group',
        'can_own_applications' => true,
        'mycrm_id' => 23820,
    ]);

    $this->postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
            'users' => [
                'id' => $user->id,
            ],
        ],
        headers: [
            RequestHeader::MyCrmOrgIdentifier->value => 123,
        ])->assertJsonValidationErrors('groups.id');

    assertDatabaseEmpty(Application::class);
});

it('supports passing application type via header', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@introducer.test',
        'mycrm_id' => 32208,
    ]);

    $group = $user->groups()->create([
        'name' => 'MyCrm Test Group',
        'can_own_applications' => true,
        'mycrm_id' => 23820,
    ]);

    $this->postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/mycrm-2521439-tnf-company'),
        ],
        headers: [
            RequestHeader::MyCrmOrgIdentifier->value => $group->mycrm_id,
            RequestHeader::MyCrmUserIdentifier->value => $user->mycrm_id,
            RequestHeader::NodifiApplicationType->value => ApplicationType::commercialCompany()->value,
        ])->assertCreated();

    assertDatabaseHas(Application::class, [
        'owner_user_id' => $user->id,
        'group_id' => $group->id,
        'type' => ApplicationType::commercialCompany()->value,
    ]);
});

it('handles sole trader without related employer', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'chris.sims@nodifi.test',
    ]);

    $group = $user->groups()->create([
        'name' => 'MyCrm Test Group',
        'can_own_applications' => true,
    ]);

    $this->postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/engagement-16115-asset-finance-referral'),
            'loans' => [
                'loanType' => 'CommercialAsset',
                'type' => 'Asset Finance',
            ],
            'users' => [
                'id' => $user->id,
            ],
            'groups' => [
                'id' => $group->id,
            ],
        ])->assertCreated();
});

it('associates liabilities with related people', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'commercial.lending@nodifi.test',
    ]);

    $group = $user->groups()->create([
        'name' => 'MyCrm Test Group',
        'can_own_applications' => true,
    ]);

    $this->postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/engagement-12350-commercial-lending'),
            'loans' => [
                'loanType' => 'CommercialAsset',
                'type' => 'Asset Finance',
            ],
            'users' => [
                'id' => $user->id,
            ],
            'groups' => [
                'id' => $group->id,
            ],
        ])->assertCreated();

    expect(Person::query()
        ->where([
            'first_name' => 'NickTest',
            'last_name' => 'DXXXXXXr',
        ])
        ->whereHas('liabilities', fn ($q) => $q->where([
            'kind_id' => '13-23',
            'amount_owing' => 32_323.0,
        ]))
        ->whereHas('expenses', fn ($q) => $q->where([
            'kind_id' => '11-32',
            'payment_amount' => 2_222.0,
        ]))
        ->exists()
    )->toBeTrue();
});

it('associates assets with related people', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $user = User::factory()->active()->create([
        'email' => 'commercial.lending@nodifi.test',
    ]);

    $group = $user->groups()->create([
        'name' => 'MyCrm Test Group',
        'can_own_applications' => true,
    ]);

    $this->postJson(
        uri: route('run-service', 'lixi-transaction'),
        data: [
            'lixi' => $this->fixture('lixi/package/engagement-12350-commercial-lending'),
            'loans' => [
                'loanType' => 'CommercialAsset',
                'type' => 'Asset Finance',
            ],
            'users' => [
                'id' => $user->id,
            ],
            'groups' => [
                'id' => $group->id,
            ],
        ])->assertCreated();

    expect(Person::query()
        ->where([
            'first_name' => 'NickTest',
            'last_name' => 'DXXXXXXr',
        ])
        ->whereHas('assets', fn ($q) => $q->where([
            'kind_id' => '10-35',
            'asset_value' => 23_123.0,
        ]))
        ->exists()
    )->toBeTrue();
});

dataset('missingPersonApplicantLeadDetailsProvider', function () {
    yield 'No person applicant' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant', []);
        }),
        'lixi.Package.Content.Application.Applicant',
    ];

    yield 'No person name' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.PersonName', null);
        }),
        'lixi.Package.Content.Application.PersonApplicant',
    ];

    yield 'No person contact' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact', null);
        }),
        'lixi.Package.Content.Application.PersonApplicant',
    ];

    yield 'No person contact details' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.EmailAddress', []);
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.Mobile', null);
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.HomePhone', null);
        }),
        'lixi.Package.Content.Application.PersonApplicant',
    ];

    yield 'Invalid person contact details' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.EmailAddress', [
                [
                    '@Email' => 'notanemail',
                ],
            ]);
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.Mobile', [
                '@Number' => '088123456',
            ]);
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.HomePhone', [
                '@Number' => '049876543',
            ]);
        }),
        'lixi.Package.Content.Application.PersonApplicant',
    ];

    // 🌶️ but first and last name should each be at least two non-space characters
    yield 'Invalid person name' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.PersonName.@FirstName', ' A ');
            Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.PersonName.@Surname', ' B ');
        }),
        'lixi.Package.Content.Application.PersonApplicant',
    ];
});

dataset('missingCompanyApplicantLeadDetailsProvider', function () {
    yield 'No applicants' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant', []);
        }),
        'lixi.Package.Content.Application.Applicant',
    ];

    yield 'No company contact' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact', null);
        }),
        'lixi.Package.Content.Application.CompanyApplicant',
    ];

    yield 'No company contact person' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.ContactPerson', null);
        }),
        'lixi.Package.Content.Application.CompanyApplicant',
    ];

    yield 'No contact details' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.Email', null);
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.OfficeMobile', null);
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.OfficePhone', null);
        }),
        'lixi.Package.Content.Application.CompanyApplicant',
    ];

    yield 'Invalid person contact details' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.Email', 'notanemail');
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.OfficeMobile', [
                '@Number' => '088123456',
            ]);
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.OfficePhone', [
                '@Number' => '049876543',
            ]);
        }),
        'lixi.Package.Content.Application.CompanyApplicant',
    ];

    // 🌶️ but first and last name should each be at least two non-space characters
    yield 'Invalid person name' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.ContactPerson.@FirstName', ' A ');
            Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.ContactPerson.@Surname', ' A ');
        }),
        'lixi.Package.Content.Application.CompanyApplicant',
    ];
});

dataset('missingTrustApplicantLeadDetailsProvider', function () {
    yield 'No applicants' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant', []);
        }),
        'lixi.Package.Content.Application.Applicant',
    ];

    yield 'No trust contact' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact', null);
        }),
        'lixi.Package.Content.Application.TrustApplicant',
    ];

    yield 'No trust contact person' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.ContactPerson', null);
        }),
        'lixi.Package.Content.Application.TrustApplicant',
    ];

    yield 'No contact details' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.Email', null);
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.OfficeMobile', null);
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.OfficePhone', null);
        }),
        'lixi.Package.Content.Application.TrustApplicant',
    ];

    yield 'Invalid person contact details' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.Email', 'notanemail');
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.OfficeMobile', [
                '@Number' => '088123456',
            ]);
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.OfficePhone', [
                '@Number' => '049876543',
            ]);
        }),
        'lixi.Package.Content.Application.TrustApplicant',
    ];

    // 🌶️ but first and last name should each be at least two non-space characters
    yield 'Invalid person name' => [
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.ContactPerson.@FirstName', ' A ');
            Arr::set($lixi, 'Package.Content.Application.TrustApplicant.0.Contact.ContactPerson.@Surname', ' A ');
        }),
        'lixi.Package.Content.Application.TrustApplicant',
    ];
});

dataset('sourceExternalReferenceProvider', function () {
    yield 'Engagement Asset Referral' => [
        'lixi/package/mycrm-2521439-tnf-company',
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.UniqueID', 'Engagement-1029-AssetFinanceReferral');
        }),
        'Assister',
        ['hybrid_tnf' => null, 'tnf' => 1],
    ];

    yield 'Engagement Asset Deal' => [
        'lixi/package/mycrm-2521439-company-applicant',
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.UniqueID', 'Engagement-1029-AssetFinance');
            Arr::set($lixi, 'Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email', 'chris.sims@introducer.test');
        }),
        'Lender',
        ['hybrid_tnf' => null, 'tnf' => null],
    ];

    yield 'Scenario' => [
        'lixi/package/mycrm-2521439',
        fn ($lixi) => tap($lixi, function (&$lixi) {
            Arr::set($lixi, 'Package.Content.Application.UniqueID', 'LoanScenario-5170396-');
            Arr::set($lixi, 'Package.Content.Application.SalesChannel.LoanWriter.Contact.@Email', 'chris.sims@introducer.test');
        }),
        null,
        ['hybrid_tnf' => null, 'tnf' => null],
    ];
});
