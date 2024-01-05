<?php

declare(strict_types=1);

namespace Tests\Feature\Services\LixiTransaction;

use App\Events\Lead\Created;
use App\Events\Services\TriggeredService;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Services
 */
class LixiTransactionServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_ingest_a_lixi_package(): void
    {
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
                $this->assertSame('Lixi-the-uuid-is-unique (LoanScenario-2521439-)', $application->source_external_reference);
                $this->assertTrue($application->owner->is($owner));
                $this->assertTrue($application->group->is($owner->groups->first()));

                $this->assertSame(1, $application->users()->where('user_id', $user->getKey())->count());
                $this->assertSame(1, $application->users()->where('user_id', $owner->getKey())->count());
                $this->assertSame(1, $application->users()->where('user_id', $actor->getKey())->count());
            }
        );

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
            return $event->eventName === 'run.lixiTransaction';
        });

        Str::createUuidsNormally();
    }

    /**
     * @test
     *
     * @dataProvider sourceExternalReferenceProvider
     * */
    public function it_sets_the_target_correctly(callable $destructor, ?string $target, array $applicationFields): void
    {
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

        $this->assertEquals($target, $application->target);

        $this->assertSame(data_get($applicationFields, 'hybrid_tnf'), $application->hybrid_tnf);
        $this->assertSame(data_get($applicationFields, 'tnf'), $application->tnf);
    }

    /** @test */
    public function it_only_attaches_the_request_user_if_the_setting_is_enabled(): void
    {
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
                $this->assertSame(0, $application->users()->where('user_id', $actor->getKey())->count());
            }
        );

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
            return $event->eventName === 'run.lixiTransaction';
        });
    }

    /** @test */
    public function it_defaults_to_consumer_asset_finance_when_loan_type_is_not_specified(): void
    {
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
            $this->assertTrue($owner->is($application->owner));
            $this->assertSame(LoanType::assetFinance()->value, $application->loan->loan_type);
            $this->assertSame(LoanKind::individual()->value, $application->loan->kind_id);
        });
    }

    /** @test */
    public function it_returns_the_nodifi_cloud_url_for_a_valid_package_on_creation(): void
    {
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

        $this->assertSame(
            "https://nodifi.nodificloud.test/my-group/applications/b2b-landing?app={$guid}",
            $response->json('links.self')
        );
    }

    /** @test */
    public function it_creates_an_empty_people_record_if_no_person_applicant_resources_exist(): void
    {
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

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $fixture,
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
                'users' => [
                    'id' => $actor->getKey(),
                ],
            ])
            ->assertCreated();

        $application = Application::query()
            ->with('people', 'calculation')
            ->firstWhere('guid', $response->json('application.guid'));

        // Ensure the default people record is created
        $this->assertSame(1, $application->people->count());

        tap($application->people->first(), function (Person $person) use ($application) {
            EnumAssertions::assertSameEnum(ApplicationType::consumerIndividual(), $application->calculation->application_type);
            $this->assertSame($person->getKey(), $application->calculation->primary_applicant_id);
            $this->assertSame('people', $application->calculation->primary_applicant_type);
        });
    }

    /** @test */
    public function it_creates_an_application_resource_for_a_valid_package(): void
    {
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

        $this->assertNotNull($application);

        $this->assertTrue($application->owner->is($owner));
        $this->assertTrue($application->group->is($owner->groups->firstWhere('name', 'My Group')));

        $this->assertTrue($application->users->contains('id', $actor->getKey()));

        $this->assertNotNull($application->loan);
        $this->assertSame('2-6', $application->loan->kind_id);
        $this->assertSame('Asset Finance', $application->loan->loan_type);

        $this->assertNotNull($application->loan);

        $this->assertNotNull($application->calculation);
        EnumAssertions::assertSameEnum(ApplicationType::consumerIndividual(), $application->calculation->application_type);

        $this->assertSame(10, $application->addresses->count());
        $this->assertSame(1, $application->people->count());
        $this->assertSame(0, $application->businesses->count());
        $this->assertSame(0, $application->liabilities->count());
        $this->assertSame(14, $application->assets->count());
        $this->assertSame(3, $application->incomes->count());
        $this->assertSame(1, $application->expenses->count());
        $this->assertSame(1, $application->occupancies->count());
        $this->assertSame(2, $application->users->count());
        $this->assertNull($application->hybrid_tnf);

        $this->assertTrue($application->leads()->doesntExist());

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_identfies_a_tick_n_flick_application(): void
    {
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

        $this->assertNotNull($application);

        $this->assertTrue($application->owner->is($owner));
        $this->assertTrue($application->group->is($owner->groups->firstWhere('name', 'My Group')));

        $this->assertTrue($application->users->contains('id', $actor->getKey()));

        $this->assertNotNull($application->loan);

        $this->assertNull($application->calculation);

        $this->assertSame(10, $application->addresses->count());
        $this->assertSame(1, $application->people->count());
        $this->assertSame(0, $application->businesses->count());
        $this->assertSame(0, $application->liabilities->count());
        $this->assertSame(14, $application->assets->count());
        $this->assertSame(3, $application->incomes->count());
        $this->assertSame(1, $application->expenses->count());
        $this->assertSame(1, $application->occupancies->count());
        $this->assertSame(2, $application->users->count());
        $this->assertNull($application->hybrid_tnf);

        $this->assertTrue(Lead::where([
            'application_id' => $application->id,
            'form' => Form::tickNFlick(),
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
            'purchase_1_purchase_price' => 15000,
        ])->whereNotNull('notes')->exists());

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");

        Event::assertDispatched(Created::class, fn (Created $event) => $event->application->is($application));
    }

    /** @test */
    public function it_identifies_a_tick_n_flick_company_application()
    {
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

        $this->assertNotNull($application);

        $this->assertTrue($application->owner->is($owner));
        $this->assertTrue($application->group->is($owner->groups->firstWhere('name', 'My Group')));

        $this->assertTrue($application->users->contains('id', $actor->getKey()));

        $this->assertNotNull($application->loan);

        $this->assertNull($application->calculation);

        $this->assertSame(5, $application->addresses->count());
        $this->assertSame(1, $application->people->count());
        $this->assertSame(1, $application->businesses->count());
        $this->assertSame(6, $application->liabilities->count());
        $this->assertSame(11, $application->assets->count());
        $this->assertSame(2, $application->incomes->count());
        $this->assertSame(6, $application->expenses->count());
        $this->assertSame(0, $application->occupancies->count());
        $this->assertSame(2, $application->users->count());
        $this->assertSame(2, $application->parts->count());
        $this->assertNull($application->hybrid_tnf);

        $this->assertDatabaseHas(Lead::class, [
            'application_id' => $application->id,
            'form' => Form::tickNFlick(),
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
            'person_1_part' => '3-4',
            'purchase_1_purchase_price' => null,
            'notes' => 'Business Application: Company 1',
        ]);

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");

        Event::assertDispatched(Created::class, fn (Created $event) => $event->application->is($application));
    }

    /** @test */
    public function it_preferences_tick_n_flick_when_introducer_and_loan_writer_are_present(): void
    {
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

        $this->assertNotNull($application);

        $this->assertTrue($application->owner->is($owner));
        $this->assertNull($application->hybrid_tnf);

        Event::assertDispatched(Created::class, fn (Created $event) => $event->application->is($application));
    }

    /** @test */
    public function it_requires_one_of_loan_writer_or_introducer(): void
    {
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
    }

    /**
     * @test
     *
     * @dataProvider missingPersonApplicantLeadDetailsProvider
     */
    public function it_requires_a_valid_person_applicant_is_specified(
        callable $destructor
    ): void {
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
            ->assertJsonValidationErrors([
                'lixi.Package.Content.Application.PersonApplicant',
            ]);

        $this->assertDatabaseCount('application_user', 0);
        $this->assertDatabaseCount(Application::class, 0);
    }

    /**
     * @test
     *
     * @dataProvider missingCompanyApplicantLeadDetailsProvider
     */
    public function it_requires_a_valid_company_applicant_is_specified(
        callable $destructor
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
            ->tap(fn ($r) => ray($r->json()))
            ->assertJsonValidationErrors([
                'lixi.Package.Content.Application.CompanyApplicant',
            ]);

        $this->assertDatabaseCount('application_user', 0);
        $this->assertDatabaseCount(Application::class, 0);
    }

    /** @test */
    public function it_correctly_sets_the_part_when_application_is_company()
    {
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

        $this->assertNotNull($application);

        $this->assertSame(1, $application->businesses->count());
        $this->assertSame(2, $application->parts->count());
        $this->assertSame(Part::director()->value, $application->lead->person_1_part);
    }

    public function missingPersonApplicantLeadDetailsProvider(): iterable
    {
        yield 'No person applicant' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.PersonApplicant', []);
            }),
        ];

        yield 'No person name' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.PersonName', null);
            }),
        ];

        yield 'No person contact' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact', null);
            }),
        ];

        yield 'No person contact details' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.EmailAddress', []);
                Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.Mobile', null);
                Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.Contact.HomePhone', null);
            }),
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
                    '@Number' => '0498765432',
                ]);
            }),
        ];

        // 🌶️ but first and last name should each be at least two non-space characters
        yield 'Invalid person name' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.PersonName.@FirstName', ' A ');
                Arr::set($lixi, 'Package.Content.Application.PersonApplicant.0.PersonName.@Surname', ' B ');
            }),
        ];
    }

    public function missingCompanyApplicantLeadDetailsProvider(): iterable
    {
        yield 'No applicants' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant', []);
            }),
        ];

        yield 'No company contact' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact', null);
            }),
        ];

        yield 'No company contact person' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.ContactPerson', null);
            }),
        ];

        yield 'No contact details' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.Email', null);
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.OfficeMobile', null);
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.OfficePhone', null);
            }),
        ];

        yield 'Invalid person contact details' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.Email', 'notanemail');
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.OfficeMobile', [
                    '@Number' => '088123456',
                ]);
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.OfficePhone', [
                    '@Number' => '0498765432',
                ]);
            }),
        ];

        // 🌶️ but first and last name should each be at least two non-space characters
        yield 'Invalid person name' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.ContactPerson.@FirstName', ' A ');
                Arr::set($lixi, 'Package.Content.Application.CompanyApplicant.0.Contact.ContactPerson.@Surname', ' A ');
            }),
        ];
    }

    public function sourceExternalReferenceProvider(): iterable
    {
        yield 'Engagement Asset Referral' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.UniqueID', 'Engagement-1029-AssetFinanceReferral');
            }),
            'Assister',
            ['hybrid_tnf' => null, 'tnf' => 1],
        ];
        yield 'Engagement Asset Deal' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.UniqueID', 'Engagement-1029-AssetFinance');
            }),
            'Lender',
            ['hybrid_tnf' => 0, 'tnf' => null],
        ];
        yield 'Scenario' => [
            fn ($lixi) => tap($lixi, function (&$lixi) {
                Arr::set($lixi, 'Package.Content.Application.UniqueID', 'LoanScenario-5170396-');
            }),
            null,
            ['hybrid_tnf' => null, 'tnf' => null],
        ];
    }
}
