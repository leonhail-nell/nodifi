<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\QuoteSetting;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of quote settings', function (): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->times(2)->create();

    $this
        ->withResourceType('quote-settings')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.index.json');
});

it('sets valid loan product enum values', function (?string $loanProduct): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'loan_product' => $loanProduct,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('loanProductProvider');

it('sets valid term requested enum values', function (?string $termRequested): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'term_requested' => $termRequested,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('termRequestedProvider');

it('sets valid payment terms enum values', function (?string $paymentTerms): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'payment_terms' => $paymentTerms,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('paymentTermsProvider');

it('sets valid residential status enum values', function (?string $residentialStatus): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'residential_status' => $residentialStatus,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('residentialStatusProvider');

it('sets valid employment type enum values', function (?string $employmentType): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'employment_type' => $employmentType,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('employmentTypeProvider');

it('sets valid credit history enum values', function (?string $creditHistory): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'credit_history' => $creditHistory,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('creditHistoryProvider');

it('sets valid business income verification method enum values', function (?string $businessIncomeVerificationMethod): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'business_income_verification_method' => $businessIncomeVerificationMethod,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('businessIncomeVerificationMethodProvider');

it('sets valid asset type enum values', function (?string $assetType): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'asset_type' => $assetType,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('assetTypeProvider');

it('sets valid vendor type enum values', function (?string $vendorType): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'vendor_type' => $vendorType,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('vendorTypeProvider');

it('sets valid vehicle condition enum values', function (?string $vehicleCondition): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'vehicle_condition' => $vehicleCondition,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('vehicleConditionProvider');

it('sets valid previous bankrupt enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\QuoteSetting $quoteSetting */
    $quoteSetting = QuoteSetting::factory()->create([
        'previous_bankrupt' => $boolean,
    ]);

    $this
        ->withResourceType('quote-settings')
        ->doRead($quoteSetting->getKey())
        ->assertOk()
        ->assertFetchedOne($quoteSetting)
        ->assertJsonSchema('schemas/quote-setting.show.json');
})->with('booleanDataProvider');

dataset('loanProductProvider', function () {
    yield 'Consumer Asset' => ['Consumer Asset'];

    yield 'Consumer Unsecured' => ['Consumer Unsecured'];

    yield 'Commercial Asset' => ['Commercial Asset'];

    yield 'Null' => [null];
});

dataset('termRequestedProvider', function () {
    yield 'Twelve' => ['12'];

    yield 'Twenty Four' => ['24'];

    yield 'Thirty Six' => ['36'];

    yield 'Forty Eight' => ['48'];

    yield 'Sixty' => ['60'];

    yield 'Seventy Two' => ['72'];

    yield 'Eighty Four' => ['84'];

    yield 'Null' => [null];
});

dataset('paymentTermsProvider', function () {
    yield 'In Arrears' => ['In Arrears'];

    yield 'In Advance' => ['In Advance'];

    yield 'Null' => [null];
});

dataset('residentialStatusProvider', function () {
    yield 'Boarder' => ['Boarder'];

    yield 'Employer Provided' => ['Employer Provided'];

    yield 'Living With Parents' => ['Living With Parents'];

    yield 'Mortgage - Owner Occupied' => ['Mortgage - Owner Occupied'];

    yield 'Own Outright' => ['Own Outright'];

    yield 'Renter - Agent' => ['Renter - Agent'];

    yield 'Renter - Private' => ['Renter - Private'];

    yield 'Null' => [null];
});

dataset('employmentTypeProvider', function () {
    yield 'Full-Time' => ['Full-Time'];

    yield 'Part-Time' => ['Part-Time'];

    yield 'Casual' => ['Casual'];

    yield 'Contract' => ['Contract'];

    yield 'Self-Employed - Sole-Trader' => ['Self-Employed - Sole-Trader'];

    yield 'Self-Employed - Company' => ['Self-Employed - Company'];

    yield 'Self-Employed - Other' => ['Self-Employed - Other'];

    yield 'Not Gainfully Employed' => ['Not Gainfully Employed'];

    yield 'Other Income' => ['Other Income'];

    yield 'Null' => [null];
});

dataset('creditHistoryProvider', function () {
    yield 'No Infringements' => ['No Infringements'];

    yield 'Paid Infringements' => ['Paid Infringements'];

    yield 'Unpaid Infringements' => ['Unpaid Infringements'];

    yield 'Unsure' => ['Unsure'];

    yield 'Null' => [null];
});

dataset('businessIncomeVerificationMethodProvider', function () {
    yield 'Full Documentation' => ['Full Documentation'];

    yield 'No Documentation' => ['No Documentation'];

    yield 'Self Declaration' => ['Self Declaration'];

    yield 'Lite Documentation' => ['Lite Documentation'];

    yield 'Null' => [null];
});

dataset('assetTypeProvider', function () {
    yield 'Motor Vehicle' => ['Motor Vehicle'];

    yield 'Leisure Goods' => ['Leisure Goods'];

    yield 'Heavy Vehicles' => ['Heavy Vehicles'];

    yield 'Agricultural Machinery' => ['Agricultural Machinery'];

    yield 'Yellow Goods' => ['Yellow Goods'];

    yield 'Other Equipment' => ['Other Equipment'];

    yield 'Null' => [null];
});

dataset('vendorTypeProvider', function () {
    yield 'Dealer' => ['Dealer'];

    yield 'Private Sale' => ['Private Sale'];

    yield 'Refinance' => ['Refinance'];

    yield 'Sale & Buyback' => ['Sale & Buyback'];

    yield 'Pre-Approval' => ['Pre-Approval'];

    yield 'Purchase' => ['Purchase'];

    yield 'Top up' => ['Top up'];

    yield 'Variation' => ['Variation'];

    yield 'Null' => [null];
});

dataset('vehicleConditionProvider', function () {
    yield 'New' => ['New'];

    yield 'Demo' => ['Demo'];

    yield 'Used' => ['Used'];

    yield 'Null' => [null];
});

dataset('booleanDataProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});
