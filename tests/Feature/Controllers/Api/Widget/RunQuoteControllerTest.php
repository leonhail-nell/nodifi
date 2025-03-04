<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Widget;

use App\Models\Application\Group;
use App\Models\Application\QuoteSetting;
use App\User;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Lottery;
use PHPUnit\Framework\Attributes;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\MocksGuzzle;
use Tests\Concerns\MocksSnowflakes;

#[Attributes\Group('Widget')]
/**
 * Don't convert this to Pest, weird things happen due to the way it is scaffolded.
 */
class RunQuoteControllerTest extends WidgetController
{
    use MatchesSnapshots;
    use MocksGuzzle;
    use MocksSnowflakes;

    protected string $routeName = 'widget.run-quote';

    protected int $statusCode = HttpResponse::HTTP_CREATED;

    protected User $user;

    protected static array $params = [
        'amount_required' => 30000,
        'balloon_requested' => 1000,
        'term_requested' => 6,
        'asset_type' => 'Car',
        'asset_condition' => 'New',
        'asset_year' => 2022,
        'sale_type' => 'Dealer',
        'residential_status' => 'Own Outright',
        'residential_move_in_date' => '2020-01-01',
        'employment_status' => 'Full-Time',
        'employment_start_date' => '2020-01-01',
        'credit_status' => 'No Infringements',
        'previously_bankrupt' => false,
        'date_of_birth' => '1994-06-24',
    ];

    protected function setUp(): void
    {
        $this->travelTo('2022-02-28');

        parent::setUp();

        Lottery::alwaysWin();

        $this->beforeApplicationDestroyed(fn () => Lottery::determineResultsNormally());

        config(['features.quotes.fetch_from_lightning' => true]);

        $this->user = tap($this->resolveActor('admin'), fn ($user) => $user
            ->defaultGroup()
            ->associate(Group::factory()->create())
            ->save()
        );

        $this->mockGuzzle([
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
            new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
            new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual-comparisonrate', false)),
        ]);
    }

    public static function itValidatesAQuoteRequestDataProvider(): iterable
    {
        yield 'Negative Amount' => [
            array_merge(static::$params, [
                'amount_required' => -1,
            ]),
            [
                'amount_required',
            ],
        ];

        yield 'Missing Amount' => [
            collect(static::$params)->forget('amount_required')->toArray(),
            [
                'amount_required',
            ],
        ];

        yield 'Invalid Term' => [
            array_merge(static::$params, [
                'term_requested' => 0,
            ]),
            [
                'term_requested',
            ],
        ];

        yield 'String Term' => [
            array_merge(static::$params, [
                'term_requested' => 'yeet',
            ]),
            [
                'term_requested',
            ],
        ];

        yield 'Missing Term' => [
            collect(static::$params)->forget('term_requested')->toArray(),
            [
                'term_requested',
            ],
        ];

        yield 'Invalid Asset Type' => [
            array_merge(static::$params, [
                'asset_type' => 'Cars',
            ]),
            [
                'asset_type',
            ],
        ];

        yield 'Missing Asset Type' => [
            collect(static::$params)->forget('asset_type')->toArray(),
            [
                'asset_type',
            ],
        ];

        yield 'Invalid Asset Condition' => [
            array_merge(static::$params, [
                'asset_condition' => 'Old',
            ]),
            [
                'asset_condition',
            ],
        ];

        yield 'Missing Asset Condition' => [
            collect(static::$params)->forget('asset_condition')->toArray(),
            [
                'asset_condition',
            ],
        ];

        yield 'Year Too Low' => [
            array_merge(static::$params, [
                'asset_year' => '1899',
            ]),
            [
                'asset_year',
            ],
        ];

        yield 'Year Too High' => [
            array_merge(static::$params, [
                'asset_year' => date('Y') + 2,
            ]),
            [
                'asset_year',
            ],
        ];

        yield 'Year As String' => [
            array_merge(static::$params, [
                'asset_year' => 'Twenty Twenty-two',
            ]),
            [
                'asset_year',
            ],
        ];

        yield 'Missing Year' => [
            collect(static::$params)->forget('asset_year')->toArray(),
            [
                'asset_year',
            ],
        ];

        yield 'Invalid Sale Type' => [
            array_merge(static::$params, [
                'sale_type' => 'Dealers',
            ]),
            [
                'sale_type',
            ],
        ];

        yield 'Missing Sale Type' => [
            collect(static::$params)->forget('sale_type')->toArray(),
            [
                'sale_type',
            ],
        ];

        yield 'Invalid Residential Status' => [
            array_merge(static::$params, [
                'residential_status' => 'asdf',
            ]),
            [
                'residential_status',
            ],
        ];

        yield 'Missing Residential Status' => [
            collect(static::$params)->forget('residential_status')->toArray(),
            [
                'residential_status',
            ],
        ];

        yield 'Invalid Employment Status' => [
            array_merge(static::$params, [
                'employment_status' => 'Casual-Time',
            ]),
            [
                'employment_status',
            ],
        ];

        yield 'Missing Employment Status' => [
            collect(static::$params)->forget('employment_status')->toArray(),
            [
                'employment_status',
            ],
        ];

        yield 'Invalid Credit Status' => [
            array_merge(static::$params, [
                'credit_status' => 'Heaps of Infringements',
            ]),
            [
                'credit_status',
            ],
        ];

        yield 'Missing Credit Status' => [
            collect(static::$params)->forget('credit_status')->toArray(),
            [
                'credit_status',
            ],
        ];

        yield 'Invalid Bankruptcy' => [
            array_merge(static::$params, [
                'previously_bankrupt' => 'maybe lol',
            ]),
            [
                'previously_bankrupt',
            ],
        ];

        yield 'Missing Bankruptcy' => [
            collect(static::$params)->forget('previously_bankrupt')->toArray(),
            [
                'previously_bankrupt',
            ],
        ];

        yield 'Balloon too High' => [
            array_merge(static::$params, [
                'balloon_requested' => 10000,
            ]),
            [
                'balloon_requested',
            ],
        ];

        yield 'Missing Balloon' => [
            collect(static::$params)->forget('balloon_requested')->toArray(),
            [
                'balloon_requested',
            ],
        ];

        yield 'Employment Start Date is not Date' => [
            array_merge(static::$params, [
                'employment_start_date' => '2022/10',
            ]),
            [
                'employment_start_date',
            ],
        ];

        yield 'Missing Employment Start Date' => [
            collect(static::$params)->forget('employment_start_date')->toArray(),
            [
                'employment_start_date',
            ],
        ];

        yield 'Residential Move in Date is not Date' => [
            array_merge(static::$params, [
                'residential_move_in_date' => '2022/10',
            ]),
            [
                'residential_move_in_date',
            ],
        ];

        yield 'Missing Residential Move in Date' => [
            collect(static::$params)->forget('residential_move_in_date')->toArray(),
            [
                'residential_move_in_date',
            ],
        ];

        yield 'Date of Birth is not Date' => [
            array_merge(static::$params, [
                'date_of_birth' => '2022/10',
            ]),
            [
                'date_of_birth',
            ],
        ];

        yield 'Missing Date of Birth' => [
            collect(static::$params)->forget('date_of_birth')->toArray(),
            [
                'date_of_birth',
            ],
        ];
    }

    #[Attributes\Test]
    public function it_runs_a_quote(): void
    {
        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])
            ->assertCreated()
            ->assertJsonStructure([
                'id',
                'user',
                'name',
                'type',
                'results',
            ])
            ->tap(fn ($response) => $this->assertMatchesJsonSnapshot($response->json()['results']));

        with(QuoteSetting::with('quote')->first(), function ($quoteSetting) {
            $this->assertNotNull($quoteSetting);
            $this->assertEquals('MyLeadGenerator Asset Finance Widget', $quoteSetting->name);
            $this->assertNotNull($quoteSetting->quote);
        });
    }

    #[Attributes\Test]
    public function it_reads_widget_settings(): void
    {
        $group = $this->user->groups->first();

        $group->settings->widget->originationFee = 1234;
        $group->settings->widget->customerDiscountRate = 30;

        $group->save();

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])
            ->assertCreated();

        with(QuoteSetting::first(), function ($quoteSetting) {
            $this->assertEquals(1234, $quoteSetting->requested_broker_fee);
            $this->assertEquals(30, $quoteSetting->customer_discount_rate);
        });
    }

    #[Attributes\Test]
    public function it_runs_with_no_widget_settings(): void
    {
        $this->user->defaultGroup()->associate(null);
        $this->user->save();

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])
            ->assertCreated();

        with(QuoteSetting::first(), function ($quoteSetting) {
            $this->assertEquals(0, $quoteSetting->requested_broker_fee);
            $this->assertEquals(0, $quoteSetting->customer_discount_rate);
        });
    }

    #[Attributes\Test]
    public function it_converts_loan_term(): void
    {
        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])
            ->assertCreated();

        $this->assertEquals(72, QuoteSetting::first()->term_requested);
    }

    #[Attributes\DataProvider('itValidatesAQuoteRequestDataProvider')]
    #[Attributes\Test]
    public function it_validates_a_quote_request($params, $errorFields): void
    {
        $this->postJson($this->route, $params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])
            ->assertJsonValidationErrors($errorFields);
    }

    #[Attributes\Test]
    public function it_sets_customer_discount_percentage_to_widget_settings_value(): void
    {
        $this->user->userSetting->update([
            'bid' => 0,
            'locked_discount' => null,
        ]);

        $group = $this->user->groups->first();
        $group->settings->widget->customerDiscountRate = 1.2;
        $group->save();

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])
            ->assertCreated();

        $this->assertEquals(1.2, QuoteSetting::first()->customer_discount_rate);
    }

    #[Attributes\Test]
    public function it_sets_customer_discount_percentage_to_locked_discount_for_bid(): void
    {
        $this->user->userSetting->forceFill([
            'bid' => 1,
            'locked_discount' => 2.0,
        ])->save();

        $this->postJson($this->route, static::$params, [
            'Authorization' => 'Bearer '.$this->resolveSecret(
                tenant()->id,
                $this->user->groups->first()->id,
                $this->user->id
            ),
        ])
            ->assertCreated();

        $this->assertEquals(2.0, QuoteSetting::first()->customer_discount_rate);
    }
}
