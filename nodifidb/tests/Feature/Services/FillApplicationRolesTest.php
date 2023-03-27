<?php

declare(strict_types=1);

namespace Tests\Feature\Services;

use App\Events\SimpleKycRequestSent;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\EventLog;
use App\Models\Application\Kind;
use App\Models\Application\Loan;
use App\Models\Application\Part as ApplicationPart;
use App\Nodifi\Enum\Kinds\Loan as KindsLoan;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\FillApplication\Exceptions\FillApplicationHttpException;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;
use Ramsey\Uuid\Uuid;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

class FillApplicationRolesTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use HasPayloads;
    use MatchesSnapshots;

    protected ?User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        Date::setTestNow(Date::make('2023-01-01'));
        Config::set('services.simplekyc.polling_attempts', 4);
        Config::set('services.simplekyc.polling_interval', 100);
        Config::set('features.fill_application.enabled', true);

        $this->actor = $this->resolveActor('admin');
    }

    /**
     * @test
     *
     * @group Slow
     */
    public function it_fills_roles_using_integration()
    {
        Config::set('services.simplekyc.polling_attempts', 6);
        Config::set('services.simplekyc.polling_interval', 1000 * 20);

        $application = $this->makeApplication(false);

        $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                    'abn' => '12608580829',
                ],
                $this->authenticateAsActor()
            )
        ->assertOk();

        $this->assertApplication($application->refresh());

        // The request was logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertTrue($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);
    }

    /**
     * @test
     *
     * @dataProvider itFillsRolesForApplicationsDataProvider
     */
    public function it_fills_roles_for_application(string $fixtureName, array $companyIdentifier, bool $hasExistingBusiness)
    {
        Config::set('services.simplekyc.polling_attempts', 6);
        Config::set('services.simplekyc.polling_interval', 1000 * 20);

        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-createApplication-%s', $fixtureName)), 200),
            new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-getApplicationData-%s', $fixtureName)), 200),
        ]);

        $application = $this->makeApplication($hasExistingBusiness);

        $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                ] + $companyIdentifier,
                $this->authenticateAsActor()
            )
        ->assertOk();

        $this->assertApplication($application->refresh());

        // The request was logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertTrue($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);
    }

    /** @test */
    public function it_retries_get_data_api_request()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-createApplication-a-fine-balance'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid-incomplete'), 400),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid-incomplete'), 400),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid-incomplete'), 400),
            new MockResponse($this->fixture('simplekyc-verify-api-response-getApplicationData-a-fine-balance'), 200),
        ]);

        $application = $this->makeApplication(false);

        $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                    'acn' => '020001807',
                ],
                $this->authenticateAsActor()
            )
        ->assertOk();

        // Application is populated.
        $this->assertApplication($application->refresh());

        // Event is logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertTrue($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);
    }

    /** @test */
    public function it_handles_failed_create_api_request()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
        ]);

        $application = $this->makeApplication(false);

        $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                    'acn' => '020001807',
                ],
                $this->authenticateAsActor()
            )
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        // Application has not changed.
        $this->assertEquals(0, $application->businesses->count());

        // Event is logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertFalse($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);
    }

    /** @test */
    public function it_handles_failed_data_api_request()
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-createApplication-a-fine-balance'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
        ]);

        $application = $this->makeApplication(false);

        $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                    'acn' => '020001807',
                ],
                $this->authenticateAsActor()
            )
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        // Application has not changed.
        $this->assertEquals(0, $application->businesses->count());

        // Event is logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertFalse($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);
    }

    /**
     * @test
     *
     * @dataProvider itFailsWithInvalidRequestDataProvider
     */
    public function it_fails_with_invalid_request($request, $invalidFields)
    {
        Saloon::fake([]);

        $this
            ->postJson(
                route('fill-application-roles'),
                $request,
                $this->authenticateAsActor()
            )
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', $invalidFields);
    }

    /** @test */
    public function it_fails_when_unauthenticated()
    {
        Saloon::fake([]);

        $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => '',
                    'abn' => '',
                ]
            )
            ->assertUnauthorized();
    }

    /** @test */
    public function it_fails_when_feature_disabled()
    {
        Saloon::fake([]);

        Config::set('features.fill_application.enabled', false);

        $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => '',
                    'abn' => '',
                ],
                $this->authenticateAsActor()
            )
            ->assertNotFound();
    }

    /** @test */
    public function it_only_works_for_commercial_company_applications()
    {
        Saloon::fake([]);

        $application = $this->makeApplication(false);
        $application->loan->kind_id = KindsLoan::trust()->value;
        $application->loan->save();

        $response = $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                    'acn' => '020001807',
                ],
                $this->authenticateAsActor()
            )
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        $this->assertEquals(
            FillApplicationHttpException::NOT_COMMERCIAL_COMPANY,
            $response->json()['message']
        );

        // Event is logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertFalse($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);
    }

    /** @test */
    public function it_only_works_for_applications_with_a_loan()
    {
        Saloon::fake([]);

        $application = $this->makeApplication(false);
        $application->loan->delete();
        $application->save();

        $response = $this
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                    'acn' => '020001807',
                ],
                $this->authenticateAsActor()
            )
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        $this->assertEquals(
            FillApplicationHttpException::LOAN_MISSING,
            $response->json()['message']
        );

        // Event is logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertFalse($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);
    }

    public function itFillsRolesForApplicationsDataProvider(): iterable
    {
        yield [
            'a-fine-balance',
            ['acn' => '020001807'],
            true,
        ];

        yield [
            'american-express',
            ['acn' => '020001807'],
            false,
        ];

        yield [
            'raa',
            ['abn' => '90020001807'],
            true,
        ];

        yield [
            'department-of-justice',
            ['abn' => '17603167157'],
            false,
        ];
    }

    public function itFailsWithInvalidRequestDataProvider(): iterable
    {
        yield [
            [
                'application-guid' => 'not-a-guid',
                'abn' => '17603167157',
            ],
            [
                'application-guid',
            ],
        ];

        yield [
            [
                'application-guid' => Uuid::uuid4(),
                'abn' => '17603167157',
            ],
            [
                'application-guid',
            ],
        ];

        yield [
            [
                'application-guid' => Uuid::uuid4(),
                'acn' => '020001807',
                'abn' => '17603167157',
            ],
            [
                'application-guid',
            ],
        ];

        yield [
            [
                'application-guid' => Uuid::uuid4(),
                'abn' => '176123467157',
            ],
            [
                'application-guid',
                'abn',
            ],
        ];

        yield [
            [
                'application-guid' => Uuid::uuid4(),
                'acn' => '176123467157',
            ],
            [
                'application-guid',
                'acn',
            ],
        ];
    }

    private function makeApplication(bool $withExistingBusiness): Application
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        $application->loan()->save(
            Loan::factory()->commercialEntity()->make()
        );

        if ($withExistingBusiness) {
            $application->businesses()->save(
                Business::factory()->commercialCompany()->make()
            );

            /** @var \App\Models\Application\Part $part */
            $part = $application->parts()->save(ApplicationPart::make());
            $part->parent()->associate($application->loan);
            $part->child()->associate($application->businesses->first());
            $part->kind()->associate(Kind::firstWhere('id', Part::applicant()->value));
            $part->save();
        }

        return $application;
    }

    private function assertApplication(Application $application): void
    {
        // Business objects exist in part tree.
        $loanParts = $application->refresh()->loan->childParts;
        $this->assertMatchesSnapshot(
            $loanParts->map->only(['kind_id', 'child_partable_type'])->toArray()
        );
        $this->assertMatchesSnapshot(
            Arr::except($loanParts->get(0)->child->toArray(), ['id', 'application_id'])
        );

        // People objects exist in part tree.
        $businessParts = $loanParts->get(0)->child->childParts;
        $this->assertMatchesSnapshot(
            $businessParts->map->only(['kind_id', 'child_partable_type'])->toArray()
        );
        $this->assertMatchesSnapshot(
            $businessParts->map->child->map->only(['first_name', 'last_name', 'middle_name', 'date_of_birth'])->toArray()
        );

        // People and businesses have been assigned to the application as well
        // as the part tree.
        $this->assertEqualsCanonicalizing(
            $loanParts->map->child->pluck('id')->toArray(),
            $application->businesses->pluck('id')->toArray()
        );
        $this->assertEqualsCanonicalizing(
            $businessParts->map->child->pluck('id')->toArray(),
            $application->people->pluck('id')->toArray()
        );

        // Addresses exist on the application.
        $this->assertMatchesSnapshot(
            $application->addresses->map->only([
                'street_number',
                'street_type',
                'street_name',
                'suburb',
                'state',
                'postcode',
                'country',
            ])->toArray()
        );

        // Occupancies exist on the application.
        $this->assertMatchesSnapshot(
            $application->occupancies->map->only([
                'occupancy_situation',
            ])->toArray()
        );

        // Incomes exist on the application.
        $this->assertMatchesSnapshot(
            $application->incomes->map->only([
                'start_date',
                'business_name',
                'income_situation',
                'employment_job_status',
                'kind_id',
            ])->toArray()
        );

        // Addresses have been assigned to the correct occupancies.
        $this->assertEquals(
            $application->occupancies->pluck('address_id')->toArray(),
            $application->addresses->pluck('id')->toArray()
        );

        // Incomes have been assigned to the correct people.
        $this->AssertEquals(
            $application->people->map(fn ($person) => $person->incomes->first()->id)->toArray(),
            $application->incomes->pluck('id')->toArray()
        );
    }
}
