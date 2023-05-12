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
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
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
        Cache::clear();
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
    public function it_fills_roles_using_integration(): void
    {
        Config::set('services.simplekyc.polling_attempts', 6);
        Config::set('services.simplekyc.polling_interval', 1000 * 20);

        $application = $this->makeApplication(false);

        rescue(fn () => $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'abn' => '12608580829',
            ], $this->authenticateAsActor())
            ->assertOk(),
            fn () => $this->markTestSkipped('SimpleKYC is likely not responding at this time.'),
            report: false
        );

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
    public function it_fills_roles_for_application(string $fixtureName, array $companyIdentifier, bool $hasExistingBusiness): void
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-createApplication-%s', $fixtureName)), 200),
            new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-getApplicationData-%s', $fixtureName)), 200),
        ]);

        $application = $this->makeApplication($hasExistingBusiness);

        $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
            ] + $companyIdentifier, $this->authenticateAsActor())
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
    public function it_retries_get_data_api_request(): void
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
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'acn' => '020001807',
            ], $this->authenticateAsActor())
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
    public function it_fails_login_api_request(): void
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-credentials'), 200),
        ]);

        $application = $this->makeApplication(false);

        $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'acn' => '020001807',
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);
    }

    /** @test */
    public function it_handles_failed_create_api_request(): void
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
        ]);

        $application = $this->makeApplication(false);

        $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'acn' => '020001807',
            ], $this->authenticateAsActor())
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
    public function it_handles_failed_data_api_request(): void
    {
        Saloon::fake([
            new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-createApplication-a-fine-balance'), 200),
            new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
        ]);

        $application = $this->makeApplication(false);

        $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'acn' => '020001807',
            ], $this->authenticateAsActor())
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
    public function it_fails_with_invalid_request($request, $invalidFields): void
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
    public function it_fails_when_unauthenticated(): void
    {
        Saloon::fake([]);

        $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => '',
                'abn' => '',
            ])
            ->assertUnauthorized();
    }

    /** @test */
    public function it_fails_when_feature_disabled(): void
    {
        Saloon::fake([]);

        Config::set('features.fill_application.enabled', false);

        $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => '',
                'abn' => '',
            ], $this->authenticateAsActor())
            ->assertNotFound();
    }

    /** @test */
    public function it_only_works_for_commercial_company_applications(): void
    {
        Saloon::fake([]);

        $application = $this->makeApplication(false);
        $application->loan->kind_id = KindsLoan::trust()->value;
        $application->loan->save();

        // Assert response status.
        $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'acn' => '020001807',
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        // Assert failure event is logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertFalse($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);

        // Assert correct exception is thrown.
        $this->expectException(FillApplicationHttpException::class);
        $this->expectExceptionCode(FillApplicationHttpException::NOT_COMMERCIAL_COMPANY);
        $this
            ->withoutExceptionHandling()
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'acn' => '020001807',
            ], $this->authenticateAsActor());
    }

    /** @test */
    public function it_only_works_for_applications_with_a_loan(): void
    {
        Saloon::fake([]);

        $application = $this->makeApplication(false);
        $application->loan->delete();
        $application->save();

        // Assert status.
        $this
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'acn' => '020001807',
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST);

        // Assert failure event is logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertFalse($event->meta['success']);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);

        // Assert correct exception is thrown.
        $this->expectException(FillApplicationHttpException::class);
        $this->expectExceptionCode(FillApplicationHttpException::MISSING_LOAN);
        $this
            ->withoutExceptionHandling()
            ->postJson(route('fill-application-roles'), [
                'application-guid' => $application->guid,
                'acn' => '020001807',
            ], $this->authenticateAsActor());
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

        yield [
            'punch-drunk-love',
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
        // Assert that the role tree is as expected.
        $this->assertMatchesJsonSnapshot($this->roleTreeToArray($application->refresh()->loan->childParts));

        // Assert that the correct amount of each resource has been
        // attached to the application.
        $this->assertMatchesSnapshot([
            'businesses' => $application->businesses->count(),
            'people' => $application->people->count(),
            'incomes' => $application->incomes->count(),
            'occupancies' => $application->occupancies->count(),
            'addresses' => $application->addresses->count(),
        ]);
    }

    /**
     * Generates an associative array of the testable data in the role tree. this
     * allows us to test the recursive data.
     */
    private function roleTreeToArray(Collection $parts): array
    {
        return $parts->map(fn (ApplicationPart $part) => [
            'kind_id' => $part->kind_id,
            'child_partable_type' => $part->child_partable_type,
            'child_data' => $part->child?->only([
                'kind_id',
                'first_name',
                'last_name',
                'middle_name',
                'date_of_birth',
                'business_legal_name',
                'abn_number',
                'acn_number',
                'business_legal_name',
                'registered_business_name',
                'nature_of_business',
                'deposit_available',
                'last_tax_return_available',
                'cash_flow_forecast_available',
                'business_phone_number',
                'date_registered_abn',
                'gst_registered',
                'date_registered_gst',
            ]),
            'child_incomes' => $part->child?->incomes?->map->only([
                'start_date',
                'business_name',
                'income_situation',
                'employment_job_status',
                'kind_id',
            ])->toArray(),
            'child_addresses' => $part->child?->addresses?->map->only([
                'street_number',
                'street_type',
                'street_name',
                'suburb',
                'state',
                'postcode',
                'country',
            ])->toArray(),
            'child_occupancies' => $part->child?->occupancies?->map(fn ($occupancy) => [
                'data' => $occupancy->only([
                    'occupancy_situation',
                ]),
                'address' => $occupancy->address?->only([
                    'street_number',
                    'street_type',
                    'street_name',
                    'suburb',
                    'state',
                    'postcode',
                    'country',
                ]),
            ])->toArray(),
            'child_parts' => $this->roleTreeToArray($part->child?->childParts ?: collect()),
        ])->toArray();
    }
}
