<?php

declare(strict_types=1);

use App\Actions\Quotes\RunWidgetQuote;
use App\Data\Quotes\QuoteSettingData;
use App\Data\Quotes\ResultData;
use App\Enums\Quote\AssetTypeLeisure;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Lottery;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\MocksGuzzle;
use Tests\Feature\Actions\Quotes\Mocks\MockCanRunQuotes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    MocksGuzzle::class,
)->group('Quotes');

beforeEach(function () {
    $this->mockGuzzle([
        new Response(200, [], json_encode(['data' => ['token' => 'thisisthetoken']])),
        new Response(200, [], $this->fixture('lightning-response-run-quote-consumer-individual', false)),
    ]);
});

it('runs a quote', function () {
    Lottery::alwaysWin();
    config(['features.quotes.fetch_from_lightning' => true]);

    $result = App::make(RunWidgetQuote::class)->__invoke(
        MockCanRunQuotes::make([
            'quote_user' => $this->resolveActor('admin'),
            'name' => 'Test Quote.',
            'description' => 'quote description',
            'loan_product' => LoanProduct::consumerAsset(),
            'amount_required' => 30000,
            'balloon_requested' => 1052.54,
            'term_requested' => 48,
            'asset_type' => AssetTypeLeisure::Jetski->value,
            'asset_condition' => Condition::new(),
            'asset_year' => 2022,
            'sale_type' => SaleType::dealer(),
            'residential_status' => ResidentialSituation::ownOutright(),
            'residential_move_in_date' => Date::parse('2020-01-01'),
            'employment_status' => EmploymentJobStatus::fullTime(),
            'employment_start_date' => Date::parse('2016-06-20'),
            'credit_status' => CreditStatus::noInfringements(),
            'previously_bankrupt' => false,
            'date_of_birth' => Date::parse('1994-06-24'),
            'customer_discount' => '0.2',
            'requested_broker_fee' => '500',
            'template' => null,
        ])
    );

    expect($result)->toBeInstanceOf(QuoteSettingData::class);
    expect($result->results)->toHaveCount(1);
    expect($result->results->first())->toBeInstanceOf(ResultData::class);
    $this->assertMatchesSnapshot($result->results->toArray());

    with(QuoteSetting::with('quote')->firstWhere('name', 'Test Quote.'), function ($quoteSetting) {
        expect($quoteSetting)->not->toBeNull();
        expect($quoteSetting->quote)->not->toBeNull();
        $this->assertMatchesSnapshot($quoteSetting->only([
            'user_id',
            'name',
            'loan_product',
            'amount_required',
            'term_requested',
            'balloon_requested',
            'asset_type',
            'sub_asset_type',
            'vendor_type',
            'vehicle_condition',
            'vehicle_year',
            'residential_status',
            'term_current_residential',
            'property_owner',
            'employment_type',
            'term_current_employment',
            'credit_history',
            'requested_broker_fee',
            'previous_bankrupt',
            'date_of_birth',
            'customer_discount_rate',
            'comparison_rate',
        ]));
    });

    Lottery::determineResultsNormally();
});

it('sets the residential status correctly', function () {
    config(['features.quotes.fetch_from_lightning' => true]);

    App::make(RunWidgetQuote::class)->__invoke(
        MockCanRunQuotes::make([
            'quote_user' => $this->resolveActor('admin'),
            'name' => 'Test Quote.',
            'description' => 'quote description',
            'loan_product' => LoanProduct::consumerAsset(),
            'amount_required' => 30000,
            'balloon_requested' => 1052.54,
            'term_requested' => 48,
            'asset_type' => AssetTypeLeisure::Jetski->value,
            'asset_condition' => Condition::new(),
            'asset_year' => 2022,
            'sale_type' => SaleType::dealer(),
            'residential_status' => ResidentialSituation::mortgageOwnerOccupied(),
            'residential_move_in_date' => Date::parse('2020-01-01'),
            'employment_status' => EmploymentJobStatus::fullTime(),
            'employment_start_date' => Date::parse('2016-06-20'),
            'credit_status' => CreditStatus::noInfringements(),
            'previously_bankrupt' => false,
            'date_of_birth' => Date::parse('1994-06-24'),
            'customer_discount' => '0.2',
            'requested_broker_fee' => '500',
            'template' => null,
        ])
    );

    with(QuoteSetting::with('quote')->firstWhere('name', 'Test Quote.'), function ($quoteSetting) {
        expect($quoteSetting->residential_status)
            ->toBe(ResidentialSituation::mortgageOwnerOccupied()->value);
    });
});

it('casts the amount required to float', function (?float $amountRequired, float $expected) {
    config(['features.quotes.fetch_from_lightning' => true]);

    App::make(RunWidgetQuote::class)->__invoke(
        MockCanRunQuotes::make([
            'quote_user' => $this->resolveActor('admin'),
            'name' => 'Test Quote.',
            'description' => 'quote description',
            'loan_product' => LoanProduct::consumerAsset(),
            'amount_required' => $amountRequired,
            'balloon_requested' => 1_052.54,
            'term_requested' => 48,
            'asset_type' => AssetTypeLeisure::Jetski->value,
            'asset_condition' => Condition::new(),
            'asset_year' => 2022,
            'sale_type' => SaleType::dealer(),
            'residential_status' => ResidentialSituation::mortgageOwnerOccupied(),
            'residential_move_in_date' => Date::parse('2020-01-01'),
            'employment_status' => EmploymentJobStatus::fullTime(),
            'employment_start_date' => Date::parse('2016-06-20'),
            'credit_status' => CreditStatus::noInfringements(),
            'previously_bankrupt' => false,
            'date_of_birth' => Date::parse('1994-06-24'),
            'customer_discount' => '0.2',
            'requested_broker_fee' => '500',
            'template' => null,
        ])
    );

    with(QuoteSetting::with('quote')->firstWhere('name', 'Test Quote.'), fn ($quoteSetting) => expect($quoteSetting->amount_required)
        ->toBe($expected)
    );
})->with([
    'Happy input' => [12_345.75, 12_345.75],
    'Whole number' => [30_000, 30_000.0],
    'Empty input' => [null, 0.0],
    'Zero input' => [0, 0.0],
    'Large value' => [999_999, 999_999.0],
    'Negative input' => [-234.5, -234.5],
]);
