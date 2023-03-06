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
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\FakeSimpleKycClient;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

class FillApplicationRolesTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use HasPayloads;
    use MatchesSnapshots;

    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        Date::setTestNow(Date::make('2023-01-01'));

        $this->actor = $this->resolveActor('admin');
    }

    /**
     * @test
     *
     * @dataProvider itFillsRolesForApplicationsDataProvider
     */
    public function it_fills_roles_for_application(string $fixtureName, array $companyIdentifier, bool $hasExistingBusiness)
    {
        $this->app->singleton(Client::class, fn () => FakeSimpleKycClient::make()->overrideResponse($fixtureName));

        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)
            ->create([
                'owner_user_id' => $this->actor->id,
            ]);

        $application->loan()->save(
            factory(Loan::class)->state('commercial-entity')->make()
        );

        if ($hasExistingBusiness) {
            $application->businesses()->save(
                factory(Business::class)->state('commercial-company')->make()
            );

            /** @var \App\Models\Application\Part $part */
            $part = $application->parts()->save(ApplicationPart::create());
            $part->parent()->associate($application->loan);
            $part->child()->associate($application->businesses->first());
            $part->kind()->associate(Kind::firstWhere('id', Part::applicant()->value));
            $part->save();
        }

        $this
            ->withoutExceptionHandling()
            ->postJson(
                route('fill-application-roles'),
                [
                    'application-guid' => $application->guid,
                ] + $companyIdentifier,
                $this->authenticateAsActor()
            )
        ->assertOk();

        // Business objects exist in part tree.
        $loanParts = $application->refresh()->loan->childParts;
        $this->assertEquals(1, $application->loan->childParts->count());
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

        // The request was logged.
        $event = EventLog::whereHas('event', fn ($query) => $query->where('name', SimpleKycRequestSent::NAME))->first();
        $this->assertNotNull($event);
        $this->assertEquals($application->id, $event->application_id);
        $this->assertEquals($this->actor->id, $event->user_id);
        $this->assertEquals($application->group_id, $event->group_id);
    }

    /** @test */
    public function it_retries_get_data_api_request()
    {
    }

    /** @test */
    public function it_handles_failed_create_api_request()
    {
    }

    /** @test */
    public function it_handles_failed_get_data_api_request()
    {
    }

    /** @test */
    public function it_fails_with_invalid_request()
    {
    }

    /** @test */
    public function it_fails_when_authorised()
    {
    }

    /** @test */
    public function it_fails_when_unauthenticated()
    {
    }

    /** @test */
    public function it_only_works_for_commercial_company_applications()
    {
    }

    /** @test */
    public function it_only_works_for_applications_with_a_loan()
    {
    }

    public function itFillsRolesForApplicationsDataProvider(): iterable
    {
        yield [
            'simplekyc-api-response-getApplicationData-a-fine-balance',
            ['acn' => '020001807'],
            true,
        ];

        yield [
            'simplekyc-api-response-getApplicationData-american-express-limited',
            ['acn' => '020001807'],
            false,
        ];

        yield [
            'simplekyc-api-response-getApplicationData-raa-of-sa',
            ['abn' => '17603167157'],
            true,
        ];

        yield [
            'simplekyc-api-response-getApplicationData-dept-of-justice',
            ['abn' => '17603167157'],
            false,
        ];
    }
}
