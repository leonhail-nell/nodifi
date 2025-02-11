<?php

namespace Tests\Feature\Controllers;

use App\Jobs\CheckSimpleKycApplicationStatus;
use App\Jobs\CreateSimpleKycApplication;
use App\Models\Application\Connector;
use App\Models\Application\KycLookup;
use App\Nodifi\Enum\Kyc\LookupStatus;
use App\Nodifi\Enum\Kyc\Source;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Saloon;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

#[Group('SimpleKyc')]
class KycLookupControllerTest extends TenantedTestCase
{
    public static function createKycLookupProvider(): array
    {
        return [
            'ABN only' => ['89 105 230 019', '89105230019', null, null],
            'ACN only' => [null, null, '105 230 019', '105230019'],
        ];
    }

    #[Test]
    public function it_can_load_kyc_lookups(): void
    {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->getJson(route('kyc.lookups.index'))
            ->assertOk();
    }

    #[Test]
    public function it_returns_kyc_lookups(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $lookup = $actor->kycLookups()->save(
            KycLookup::factory()->make()
        );

        $this
            ->getJson(route('kyc.lookups.index'))
            ->assertOk()
            ->assertJsonFragment([
                'id' => $lookup->guid,
                'entity' => $lookup->entity,
                'source' => 'SimpleKyc',
                'status' => [
                    'name' => 'Pending',
                    'final' => false,
                ],
                'links' => [
                    'self' => route('kyc.lookups.show', $lookup),
                ],
            ])
            ->assertJsonMissingPath('data.0.links.pdf')
            ->assertJsonMissingPath('data.0.links.tree')
            ->assertJsonMissingPath('data.0.owner');
    }

    #[Test]
    public function it_includes_signed_urls_when_lookup_is_complete(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $lookup = KycLookup::factory()->complete()->create();

        $this
            ->getJson(route('kyc.lookups.index'))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($lookup) {
                $this->assertArrayHasKey('pdf', $response->json('data.0.links'));
                $this->assertArrayHasKey('tree', $response->json('data.0.links'));

                $this->assertSignedRoute($response->json('data.0.links.pdf'), 'kyc.reports.pdf.show', [
                    'lookup' => $lookup,
                ]);

                $this->assertSignedRoute($response->json('data.0.links.tree'), 'kyc.reports.tree.show', [
                    'lookup' => $lookup,
                ]);
            });
    }

    #[Test]
    public function it_does_not_show_other_user_lookups(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->kycLookups()->save(
            KycLookup::factory()->make([
                'entity' => 'For you',
            ])
        );

        $other = KycLookup::factory()->create([
            'entity' => 'Not for you',
        ]);

        $this
            ->getJson(route('kyc.lookups.index', [
                'filter' => [
                    'owner' => $other->user_id,
                ],
            ]))
            ->assertOk()
            ->assertJsonFragment([
                'entity' => 'For you',
            ])
            ->assertJsonMissing([
                'entity' => 'Not for you',
            ]);
    }

    #[Test]
    public function it_sorts_by_lookup_date_descending_by_default(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->kycLookups()->save(
            KycLookup::factory()->make([
                'guid' => 'first',
            ])
        );

        $this->travel(1)->minute();

        $actor->kycLookups()->save(
            KycLookup::factory()->make([
                'guid' => 'second',
            ])
        );

        $this
            ->getJson(route('kyc.lookups.index'))
            ->assertOk()
            ->assertJsonPath('data.0.id', 'second')
            ->assertJsonPath('data.1.id', 'first');
    }

    #[Test]
    public function it_allows_specifying_per_page_limit(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->kycLookups()->saveMany(
            KycLookup::factory()->times(30)->make()
        );

        $this
            ->getJson(route('kyc.lookups.index', [
                'filter' => [
                    'per_page' => 10,
                ],
            ]))
            ->assertOk()
            ->assertJsonPath('meta.per_page', 10)
            ->tap(function (TestResponse $response) {
                $this->assertNotNull($response->json('links.next'));
            });
    }

    #[Test]
    public function it_can_filter_by_entity_name(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->kycLookups()->saveMany(
            KycLookup::factory()->times(2)->sequence(
                ['entity' => 'Nodifi'],
                ['entity' => 'Loan Market Asset Finance'],
            )->make()
        );

        $this
            ->getJson(route('kyc.lookups.index', [
                'filter' => [
                    'entity' => 'Nodifi',
                ],
            ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertCount(1, $response->json('data'));
                $this->assertSame('Nodifi', $response->json('data.0.entity'));
            });
    }

    #[Test]
    public function it_can_filter_by_status(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->kycLookups()->saveMany(
            KycLookup::factory()->times(2)->sequence(
                ['entity' => 'Nodifi', 'status' => LookupStatus::Complete],
                ['entity' => 'Loan Market Asset Finance', 'status' => LookupStatus::InProgress],
            )->make()
        );

        $this
            ->getJson(route('kyc.lookups.index', [
                'filter' => [
                    'status' => LookupStatus::InProgress->value,
                ],
            ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertCount(1, $response->json('data'));
                $this->assertSame('Loan Market Asset Finance', $response->json('data.0.entity'));
            });
    }

    #[Test]
    public function it_can_filter_by_owner(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $lookups = KycLookup::factory()->times(2)->sequence(
            ['entity' => 'Nodifi', 'status' => LookupStatus::Complete],
            ['entity' => 'Loan Market Asset Finance', 'status' => LookupStatus::InProgress],
        )->create();

        $this
            ->getJson(route('kyc.lookups.index', [
                'filter' => [
                    'owner' => $lookups->first()->user_id,
                ],
            ]))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($lookups) {
                $this->assertCount(1, $response->json('data'));
                $this->assertSame($lookups->first()->owner->name, $response->json('data.0.owner.name'));
            });
    }

    #[Test]
    public function it_can_filter_by_abn(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        KycLookup::factory()->times(2)->sequence(
            ['entity' => 'Nodifi', 'abn' => '19619419028'],
            ['entity' => 'Loan Market Asset Finance', 'abn' => '89105230019'],
        )->create();

        $this
            ->getJson(route('kyc.lookups.index', [
                'filter' => [
                    'abn' => '89105230019',
                ],
            ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertCount(1, $response->json('data'));
                $this->assertSame('Loan Market Asset Finance', $response->json('data.0.entity'));
                $this->assertSame('89105230019', $response->json('data.0.abn'));
            });
    }

    #[Test]
    public function it_can_filter_by_acn(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        KycLookup::factory()->times(2)->sequence(
            ['entity' => 'Nodifi', 'acn' => '619419028'],
            ['entity' => 'Loan Market Asset Finance', 'acn' => '105230019'],
        )->create();

        $this
            ->getJson(route('kyc.lookups.index', [
                'filter' => [
                    'acn' => '619419028',
                ],
            ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                $this->assertCount(1, $response->json('data'));
                $this->assertSame('Nodifi', $response->json('data.0.entity'));
                $this->assertSame('619419028', $response->json('data.0.acn'));
            });
    }

    #[Test]
    public function it_returns_all_kyc_lookups_for_admin_users(): void
    {
        Carbon::setTestNow('2023-04-18 05:31:18');

        Passport::actingAs($actor = $this->resolveActor('admin'));

        $actor->kycLookups()->save(
            KycLookup::factory()->make([
                'external_reference' => 'testing',
                'guid' => 'admin-entity',
                'entity' => 'Admin Entity',
            ])
        );

        $this->travel(1)->hour();

        $others = KycLookup::factory()->times(5)->create();

        $this
            ->getJson(route('kyc.lookups.index'))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($others) {
                $this->assertEqualsCanonicalizing(
                    $others->pluck('guid')->merge(['guid' => 'admin-entity'])->values()->toArray(),
                    collect($response->json('data'))->pluck('id')->values()->toArray()
                );
            })
            ->assertJsonPath('data.5.external_reference', 'testing')
            ->assertJsonPath('data.5.owner.id', '1')
            ->assertJsonPath('data.5.owner.name', $actor->name);
    }

    #[Test]
    public function it_can_load_an_individual_lookup(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $lookup = $actor->kycLookups()->save(
            KycLookup::factory()->make()
        );

        $this
            ->getJson(route('kyc.lookups.show', $lookup))
            ->assertOk()
            ->assertJsonFragment([
                'id' => $lookup->guid,
                'entity' => $lookup->entity,
                'source' => 'SimpleKyc',
                'status' => [
                    'name' => 'Pending',
                    'final' => false,
                ],
                'links' => [
                    'self' => route('kyc.lookups.show', $lookup),
                ],
            ]);
    }

    #[Test]
    public function it_includes_signed_reports_for_complete_lookups(): void
    {
        Passport::actingAs($actor = $this->resolveActor('user'));

        $lookup = $actor->kycLookups()->save(
            KycLookup::factory()->complete()->make()
        );

        $this
            ->getJson(route('kyc.lookups.show', $lookup))
            ->assertOk()
            ->tap(function (TestResponse $response) use ($lookup) {
                $this->assertArrayHasKey('pdf', $response->json('data.links'));
                $this->assertArrayHasKey('tree', $response->json('data.links'));

                $this->assertSignedRoute($response->json('data.links.pdf'), 'kyc.reports.pdf.show', [
                    'lookup' => $lookup,
                ]);

                $this->assertSignedRoute($response->json('data.links.tree'), 'kyc.reports.tree.show', [
                    'lookup' => $lookup,
                ]);
            });
    }

    #[Test]
    public function it_cannot_load_another_user_lookups(): void
    {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->getJson(route('kyc.lookups.show', KycLookup::factory()->create()))
            ->assertForbidden();
    }

    #[Test]
    public function it_allows_admin_users_to_see_all_lookups(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $lookup = KycLookup::factory()->create();

        $this
            ->getJson(route('kyc.lookups.show', $lookup))
            ->assertOk()
            ->assertJsonPath('data.external_reference', $lookup->external_reference)
            ->assertJsonPath('data.owner.id', $lookup->user_id)
            ->assertJsonPath('data.owner.name', $lookup->owner->name)
            ->assertJsonFragment([
                'id' => $lookup->guid,
            ]);
    }

    #[DataProvider('createKycLookupProvider')]
    #[Test]
    public function it_can_create_a_new_kyc_lookup(
        ?string $abn,
        ?string $storedAbn,
        ?string $acn,
        ?string $storedAcn,
    ): void {
        Bus::fake(CreateSimpleKycApplication::class);

        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->ownedConnectors()->save(
            Connector::factory()->active()->simpleKyc()->make()
        );

        $fixture = $this->fixture('simplekyc-verify-api-response-createApplication-raa');
        Arr::set($fixture, 'applicationId', 'simple-kyc-application-id');

        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($fixture, 200),
        ]);

        $this
            ->postJson(route('kyc.lookups.store'), [
                'entity' => 'Loan Market Asset Finance',
                'abn' => $abn,
                'acn' => $acn,
                'source' => Source::SimpleKyc,
            ])
            ->assertCreated();

        $this->assertNotNull($kycLookup = KycLookup::firstWhere([
            'user_id' => $actor->id,
            'entity' => 'Loan Market Asset Finance',
            'abn' => $storedAbn,
            'acn' => $storedAcn,
            'status' => LookupStatus::Pending,
            'source' => Source::SimpleKyc,
        ]));

        Bus::assertDispatched(fn (CreateSimpleKycApplication $job) => $job->kycLookup->is($kycLookup));
    }

    #[Test]
    public function it_dispatches_application_status_check(): void
    {
        Carbon::setTestNow('2023-04-19 14:15:00');

        Bus::fake(CheckSimpleKycApplicationStatus::class);

        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-createApplication-a-fine-balance'), 200),
        ]);

        Passport::actingAs($actor = $this->resolveActor('user'));

        $actor->ownedConnectors()->save(
            Connector::factory()->active()->simpleKyc()->make()
        );

        $this
            ->postJson(route('kyc.lookups.store'), [
                'entity' => 'A SIMPLE WISH INCORPORATED',
                'abn' => '12732043454',
                'source' => Source::SimpleKyc,
            ])
            ->assertCreated();

        $this->assertNotNull($kycLookup = KycLookup::firstWhere([
            'user_id' => $actor->id,
            'entity' => 'A SIMPLE WISH INCORPORATED',
            'abn' => '12732043454',
            'status' => LookupStatus::InProgress,
            'source' => Source::SimpleKyc,
        ]));

        Bus::assertDispatched(function (CheckSimpleKycApplicationStatus $job) use ($kycLookup) {
            return $job->kycLookup->is($kycLookup)
                && $job->delay->equalTo(Date::now()->addSeconds(15));
        });
    }

    #[Test]
    public function it_requires_a_kyc_connector_to_create_lookups(): void
    {
        Bus::fake([
            CreateSimpleKycApplication::class,
        ]);

        Passport::actingAs($actor = User::factory()->registered()->create());

        $this
            ->postJson(route('kyc.lookups.store'), [
                'entity' => 'Loan Market Asset Finance',
                'abn' => '89 105 230 019',
                'source' => Source::SimpleKyc,
            ])
            ->assertForbidden();

        $this->assertDatabaseEmpty(KycLookup::class);

        Bus::assertNotDispatched(CreateSimpleKycApplication::class);
    }
}
