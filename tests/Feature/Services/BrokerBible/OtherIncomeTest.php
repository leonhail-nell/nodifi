<?php

namespace Tests\Feature\Services\BrokerBible;

use App\Models\Central\Lender;
use Database\Seeders\Tests\BrokerBibleOtherIncomeTestSeeder;
use Laravel\Passport\Passport;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\FlagsFeatures;
use Tests\TenantedTestCase;

/**
 * @group BrokerBible
 */
class OtherIncomeTest extends TenantedTestCase
{
    use FlagsFeatures;
    use MatchesSnapshots;

    protected $connectionsToTransact = [
        'central',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        config(['features.broker_bible.enabled' => true]);
    }

    /** @test */
    public function it_can_load_the_other_income_service(): void
    {
        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->getJson(route('run-broker-bible', [
                'appendix' => 'other-income',
            ]))
            ->assertOk();
    }

    /** @test */
    public function it_disallows_unauthenticated_users(): void
    {
        $this
            ->getJson(route('run-broker-bible', [
                'appendix' => 'other-income',
            ]))
            ->assertUnauthorized();
    }

    /** @test */
    public function it_disallows_guest_users(): void
    {
        $this
            ->getJson(route('run-broker-bible', [
                'appendix' => 'other-income',
            ]), $this->authenticateAsGuest())
            ->assertForbidden();
    }

    /** @test */
    public function it_returns_lenders_with_only_other_income_facets(): void
    {
        $this->seed(BrokerBibleOtherIncomeTestSeeder::class);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->getJson(route('run-broker-bible', [
                'appendix' => 'other-income',
            ]))
            ->assertOk();

        $this->assertMatchesJsonSnapshot($response->json());

        $this->assertSame(
            ['other-income'],
            collect($response->json('data.0.facets.consumer.*.data'))->map(fn ($values) => array_keys($values))->flatten()->unique()->toArray()
        );
    }

    /** @test */
    public function it_only_returns_lenders_that_have_other_income_facets(): void
    {
        $this->seed(BrokerBibleOtherIncomeTestSeeder::class);

        /** @var \App\Models\Central\Lender $omitted */
        $omitted = Lender::factory()->active()->create();
        $omitted->facets()->create([
            'applicant_type' => 'Consumer',
            'loan_type' => 'Secured',
        ]);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->getJson(route('run-broker-bible', [
                'appendix' => 'other-income',
            ]))
            ->assertOk();

        $this->assertMatchesJsonSnapshot($response->json());

        $this->assertTrue(
            collect($response->json('data'))->where('name', $omitted->name)->isEmpty()
        );
    }
}
