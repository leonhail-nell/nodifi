<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Kinds\Loan as LoanKind;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\LoanType;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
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
    public function it_can_ingest_a_lixi_package()
    {
        Event::fake(TriggeredService::class);

        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor = $this->resolveActor('admin'));

            $actor->load('groups');
        });

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
            ])
            ->assertCreated();

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
            return $event->eventName === 'run.lixiTransaction';
        });
    }

    /** @test */
    public function it_requires_the_lixi_package()
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('lixi')
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);

        Storage::assertExists($key = "lixi-request-{$response->headers->get('X-Request-ID')}");

        // This ensures we are only ever storing the *encrypted* Lixi package
        $this->assertStringNotContainsString('"lixi"', Storage::get($key));
    }

    /**
     * @test
     * @dataProvider invalidPackageProvider
     */
    public function it_requires_a_valid_lixi_package(array $package)
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $package,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('lixi')
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);

        Storage::assertExists($key = "lixi-request-{$response->headers->get('X-Request-ID')}");

        // This ensures we are only ever storing the *encrypted* Lixi package
        $this->assertStringNotContainsString('"lixi"', Storage::get($key));
    }

    /** @test */
    public function it_requires_a_valid_transaction_type()
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [],
                        ],
                        'SchemaVersion' => [
                            '@LIXITransactionType' => 'ACC',
                            '@LIXIVersion' => '2.6.35',
                        ],
                    ],
                ],
            ])
            ->assertJsonValidationErrors('lixi.Package.SchemaVersion.@LIXITransactionType')
            ->assertStatus(422);

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_requires_a_valid_transaction_version()
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => [
                    'Package' => [
                        'Content' => [
                            'Application' => [],
                        ],
                        'SchemaVersion' => [
                            '@LIXITransactionType' => 'CAL',
                            '@LIXIVersion' => '2.6.34',
                        ],
                    ],
                ],
            ])
            ->assertJsonValidationErrors('lixi.Package.SchemaVersion.@LIXIVersion')
            ->assertStatus(422);

        Storage::assertExists("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_requires_a_valid_loan_type_when_present()
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'loans' => [
                    'type' => 'Invalid type',
                ],
            ])
            ->assertJsonValidationErrors('loans.type')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_a_valid_loan_product_when_present()
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'loans' => [
                    'product' => 'Invalid type',
                ],
            ])
            ->assertJsonValidationErrors('loans.product')
            ->assertStatus(422);
    }

    /** @test */
    public function it_requires_a_valid_loan_kind_when_present()
    {
        Storage::fake();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'loans' => [
                    'kind' => 'Invalid kind',
                ],
            ])
            ->assertJsonValidationErrors('loans.kind')
            ->assertStatus(422);
    }

    /** @test */
    public function it_defaults_to_consumer_asset_finance_when_loan_type_is_not_specified()
    {
        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor);

            $actor->load('groups');
        });

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521440'),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('loan')
            ->firstWhere('guid', $response->json('application.guid'));

        tap($application->loan, function (Loan $loan) {
            $this->assertSame(LoanType::assetFinance()->value, $loan->loan_type);
            $this->assertSame(LoanProduct::consumerAsset()->value, $loan->lead_purpose);
            $this->assertSame(LoanKind::individual()->value, $loan->kind_id);
        });
    }

    /** @test */
    public function it_creates_an_application_resource_for_a_valid_package()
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
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('owner', 'users', 'group', 'loan', 'sub', 'calculation', 'addresses', 'people', 'businesses', 'liabilities', 'assets', 'incomes', 'expenses', 'occupancies')
            ->firstWhere('guid', $response->json('application.guid'));

        $this->assertNotNull($application);

        $this->assertTrue($application->owner->is($actor));
        $this->assertTrue($application->group->is($actor->groups->firstWhere('name', 'My Group')));

        $this->assertTrue($application->users->contains('id', $actor->getKey()));

        $this->assertNotNull($application->loan);
        $this->assertSame('2-6', $application->loan->kind_id);
        $this->assertSame('Asset Finance', $application->loan->loan_type);
        $this->assertSame('Consumer Asset', $application->loan->lead_purpose);

        $this->assertNotNull($application->sub);
        $this->assertNotNull($application->loan);

        $this->assertNotNull($application->calculation);
        $this->assertSame('Consumer - Individual', $application->calculation->application_type);

        $this->assertSame(10, $application->addresses->count());
        $this->assertSame(1, $application->people->count());
        $this->assertSame(0, $application->businesses->count());
        $this->assertSame(4, $application->liabilities->count());
        $this->assertSame(14, $application->assets->count());
        $this->assertSame(3, $application->incomes->count());
        $this->assertSame(3, $application->expenses->count());
        $this->assertSame(1, $application->occupancies->count());

        // Don't store the pacakge on successful ingest
        Storage::assertMissing("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /**
     * @test
     * @dataProvider applicationIncomeProvider
     */
    public function it_handles_applicant_income(string $package, string $kind, string $resource, int $count)
    {
        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor);

            $actor->load('groups');
        });

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture("lixi/package/{$package}"),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('incomes', "{$resource}.incomes")
            ->firstWhere('guid', $response->json('application.guid'));

        // Ensure the income is attached to the application
        $this->assertSame($count, $application->incomes->where('kind_id', $kind)->count());

        // Ensure the income is attached to the resource
        $this->assertSame($count, $application->{$resource}->filter(function ($resource) use ($kind) {
            return $resource->incomes->contains('kind_id', $kind);
        })->count());
    }

    /** @test */
    public function it_handles_real_estate_income()
    {
        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor);

            $actor->load('groups');
        });

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('people.incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        // Ensure the income is attached to the person
        $this->assertSame(1, $application->people->filter(function ($person) {
            return $person->incomes->contains('kind_id', '12-21');
        })->count());
    }

    /** @test */
    public function it_handles_real_estate_liability()
    {
        /** @var \App\User $actor */
        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor);

            $actor->load('groups');
        });

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
                'groups' => [
                    'id' => $actor->groups->first()->getKey(),
                ],
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('liabilities', 'people.liabilities')
            ->firstWhere('guid', $response->json('application.guid'));

        // Ensure the liability is attached to the application
        $this->assertSame(1, $application->liabilities->where('kind_id', '13-20')->count());
        $this->assertSame(1, $application->liabilities->where('kind_id', '13-21')->count());

        // Ensure the liability is attached to the person
        $this->assertSame(2, $application->people->filter(function ($person) {
            return $person->liabilities->contains('kind_id', '13-20');
        })->count());

        $this->assertSame(2, $application->people->filter(function ($person) {
            return $person->liabilities->contains('kind_id', '13-21');
        })->count());
    }

    public function invalidPackageProvider(): iterable
    {
        yield 'Empty' => [[]];
        yield 'No content' => [['Package' => []]];
        yield 'No application' => [['Package' => ['Content' => []]]];
        yield 'Invalid data' => [
            [
                'Package' => [
                    'Content' => [
                        'Application' => [
                            'Address' => [
                                [
                                    '@AustralianPostCode' => 1234,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public function applicationIncomeProvider(): iterable
    {
        yield 'PAYG' => ['mycrm-2521440', '12-28', 'people', 1];
        yield 'Self employed' => ['mycrm-2521440', '12-29', 'people', 1];
        yield 'Not employed' => ['mycrm-2521457-not-employed', '12-2', 'people', 1];
        yield 'Company' => ['mycrm-2521439-company-applicant', '12-30', 'businesses', 1];
        yield 'Real estate asset' => ['mycrm-2521439-company-applicant', '12-21', 'assets', 1];
    }
}
