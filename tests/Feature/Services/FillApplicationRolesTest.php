<?php

declare(strict_types=1);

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
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Ramsey\Uuid\Uuid;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    HasPayloads::class,
    MocksSnowflakes::class,
)->group('Services');

beforeEach(function () {
    $this->travelTo('2023-01-01');

    Cache::clear();
    Config::set('services.simplekyc.polling_attempts', 4);
    Config::set('services.simplekyc.polling_interval', 100);
    Config::set('features.fill_application.enabled', true);

    $this->actor = $this->resolveActor('admin');
});

it('fills roles for application', function (string $fixtureName, array $companyIdentifier, bool $hasExistingBusiness) {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-createApplication-%s', $fixtureName)), 200),
        new MockResponse($this->fixture(sprintf('simplekyc-verify-api-response-getApplicationData-%s', $fixtureName)), 200),
    ]);

    $application = makeApplication($this, $hasExistingBusiness);

    $this
        ->postJson(route('fill-application-roles'), [
            'application-guid' => $application->guid,
        ] + $companyIdentifier, $this->authenticateAsActor())
        ->assertOk();

    assertApplication($application->refresh());

    // The request was logged.
    $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
    expect($event)->not->toBeNull();
    expect($event->meta['success'])->toBeTrue();
    expect($event->application_id)->toEqual($application->id);
    expect($event->user_id)->toEqual($this->actor->id);
    expect($event->group_id)->toEqual($application->group_id);
})->with('itFillsRolesForApplicationsDataProvider');

it('retries get data api request', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-createApplication-a-fine-balance'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid-incomplete'), 400),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid-incomplete'), 400),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid-incomplete'), 400),
        new MockResponse($this->fixture('simplekyc-verify-api-response-getApplicationData-a-fine-balance'), 200),
    ]);

    $application = makeApplication($this, false);

    $this
        ->postJson(route('fill-application-roles'), [
            'application-guid' => $application->guid,
            'acn' => '020001807',
        ], $this->authenticateAsActor())
        ->assertOk();

    // Application is populated.
    assertApplication($application->refresh());

    // Event is logged.
    $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
    expect($event)->not->toBeNull();
    expect($event->meta['success'])->toBeTrue();
    expect($event->application_id)->toEqual($application->id);
    expect($event->user_id)->toEqual($this->actor->id);
    expect($event->group_id)->toEqual($application->group_id);
});

it('fails login api request', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-credentials'), 200),
    ]);

    $application = makeApplication($this, false);

    $this
        ->postJson(route('fill-application-roles'), [
            'application-guid' => $application->guid,
            'acn' => '020001807',
        ], $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('handles failed create api request', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
    ]);

    $application = makeApplication($this, false);

    $this
        ->postJson(route('fill-application-roles'), [
            'application-guid' => $application->guid,
            'acn' => '020001807',
        ], $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);

    // Application has not changed.
    expect($application->businesses->count())->toEqual(0);

    // Event is logged.
    $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
    expect($event)->not->toBeNull();
    expect($event->meta['success'])->toBeFalse();
    expect($event->application_id)->toEqual($application->id);
    expect($event->user_id)->toEqual($this->actor->id);
    expect($event->group_id)->toEqual($application->group_id);
});

it('handles failed data api request', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-createApplication-a-fine-balance'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
    ]);

    $application = makeApplication($this, false);

    $this
        ->postJson(route('fill-application-roles'), [
            'application-guid' => $application->guid,
            'acn' => '020001807',
        ], $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);

    // Application has not changed.
    expect($application->businesses->count())->toEqual(0);

    // Event is logged.
    $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
    expect($event)->not->toBeNull();
    expect($event->meta['success'])->toBeFalse();
    expect($event->application_id)->toEqual($application->id);
    expect($event->user_id)->toEqual($this->actor->id);
    expect($event->group_id)->toEqual($application->group_id);
});

it('fails with invalid request', function ($request, $invalidFields) {
    Saloon::fake([]);

    $this
        ->postJson(
            route('fill-application-roles'),
            $request,
            $this->authenticateAsActor()
        )
        ->assertStatus(Response::HTTP_BAD_REQUEST)
        ->assertJsonPath('fields', $invalidFields);
})->with('itFailsWithInvalidRequestDataProvider');

it('fails when unauthenticated', function () {
    Saloon::fake([]);

    $this
        ->postJson(route('fill-application-roles'), [
            'application-guid' => '',
            'abn' => '',
        ])
        ->assertUnauthorized();
});

it('fails when feature disabled', function () {
    Saloon::fake([]);

    Config::set('features.fill_application.enabled', false);

    $this
        ->postJson(route('fill-application-roles'), [
            'application-guid' => '',
            'abn' => '',
        ], $this->authenticateAsActor())
        ->assertNotFound();
});

it('only works for commercial company applications', function () {
    Saloon::fake([]);

    $application = makeApplication($this, false);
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
    expect($event)->not->toBeNull();
    expect($event->meta['success'])->toBeFalse();
    expect($event->application_id)->toEqual($application->id);
    expect($event->user_id)->toEqual($this->actor->id);
    expect($event->group_id)->toEqual($application->group_id);

    // Assert correct exception is thrown.
    $this->expectException(FillApplicationHttpException::class);
    $this->expectExceptionCode(FillApplicationHttpException::NOT_COMMERCIAL_COMPANY);
    $this
        ->withoutExceptionHandling()
        ->postJson(route('fill-application-roles'), [
            'application-guid' => $application->guid,
            'acn' => '020001807',
        ], $this->authenticateAsActor());
});

it('only works for applications with a loan', function () {
    Saloon::fake([]);

    $application = makeApplication($this, false);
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
    expect($event)->not->toBeNull();
    expect($event->meta['success'])->toBeFalse();
    expect($event->application_id)->toEqual($application->id);
    expect($event->user_id)->toEqual($this->actor->id);
    expect($event->group_id)->toEqual($application->group_id);

    // Assert correct exception is thrown.
    $this->expectException(FillApplicationHttpException::class);
    $this->expectExceptionCode(FillApplicationHttpException::MISSING_LOAN);
    $this
        ->withoutExceptionHandling()
        ->postJson(route('fill-application-roles'), [
            'application-guid' => $application->guid,
            'acn' => '020001807',
        ], $this->authenticateAsActor());
});

dataset('itFillsRolesForApplicationsDataProvider', function () {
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
});

dataset('itFailsWithInvalidRequestDataProvider', function () {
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
});

function makeApplication(TenantedTestCase $test, bool $withExistingBusiness): Application
{
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()
        ->create([
            'owner_user_id' => $test->actor->id,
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
function assertApplication(Application $application): void
{
    // Assert that the role tree is as expected.
    expect(roleTreeToArray($application->refresh()->loan->childParts))->toMatchSnapshot();

    // Assert that the correct amount of each resource has been
    // attached to the application.
    expect([
        'businesses' => $application->businesses->count(),
        'people' => $application->people->count(),
        'incomes' => $application->incomes->count(),
        'occupancies' => $application->occupancies->count(),
        'addresses' => $application->addresses->count(),
    ])->toMatchSnapshot();
}

/**
 * Generates an associative array of the testable data in the role tree. this
 * allows us to test the recursive data.
 */
function roleTreeToArray(Collection $parts): array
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
        'child_parts' => roleTreeToArray($part->child?->childParts ?: collect()),
    ])->toArray();
}
