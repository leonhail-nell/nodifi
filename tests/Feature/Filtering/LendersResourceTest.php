<?php

namespace Tests\Feature\Filtering;

use App\Enums\LenderFeature;
use App\Models\Application\Lender;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

#[Group('Filtering')]
#[Group('FAM')]
final class LendersResourceTest extends TenantedTestCase
{
    use FiltersJsonApiRequests;
    use MakesJsonApiRequests;
    use YieldsResources;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    #[Test]
    public function it_can_filter_lenders_by_supported_features(): void
    {
        [$consumerSecured, $commercialSecured] = Lender::factory()->createMany([
            ['name' => 'testing secured consumer first', 'features' => LenderFeature::ConsumerSecured->value],
            ['name' => 'testing secured commercial first', 'features' => LenderFeature::CommercialSecured->value],
            ['name' => 'testing unsecured consumer first', 'features' => LenderFeature::ConsumerUnsecured->value],
            ['name' => 'testing unsecured commercial first', 'features' => LenderFeature::CommercialUnsecured->value],
        ]);

        $this
            ->withResourceType('lenders')
            ->doSearch([
                'filter' => [
                    // We need to explicitly filter for the factory lenders we just created,
                    // otherwise we will end up getting resulf rom seeded lender records.
                    '[name~testing secured]',
                    'supports' => [
                        'ConsumerSecured',
                        'CommercialSecured',
                    ],
                ],
            ])
            ->tap(function (TestResponse $response) {
                $this->assertEqualsCanonicalizing([
                    'ConsumerSecured',
                ], $response->json('data.0.attributes.features'));

                $this->assertEqualsCanonicalizing([
                    'CommercialSecured',
                ], $response->json('data.1.attributes.features'));
            })
            ->assertFetchedMany([
                $consumerSecured,
                $commercialSecured,
            ]);
    }

    #[Test]
    public function it_handles_invalid_support_flags(): void
    {
        $consumerSecured = Lender::factory()->create([
            'name' => 'testing consumer secured',
            'features' => LenderFeature::ConsumerSecured->value,
        ]);

        $this
            ->withResourceType('lenders')
            ->doSearch([
                'filter' => [
                    '[name~testing consumer]',
                    'supports' => [
                        'ConsumerSecured',
                        'IsThisTheRealLife',
                    ],
                ],
            ])
            ->assertFetchedMany([
                $consumerSecured,
            ]);
    }

    #[Test]
    public function it_handles_empty_support_flags(): void
    {
        $this
            ->withResourceType('lenders')
            ->doSearch([
                'page' => [
                    'size' => 10,
                ],
                'filter' => [
                    'supports' => [
                        // These are all invalid, so the filter won't be applied and all results are returned
                        'IsThisJustFantasy',
                        '',
                        null,
                    ],
                ],
            ])
            ->assertFetchedMany(Lender::take(10)->get());
    }
}
