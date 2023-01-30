<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class QuoteSettingTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_quote_settings()
    {
        /** @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings', 2)->create();

        $this
            ->withResourceType('quote-settings')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.index.json');
    }

    /**
     * @test
     *
     * @dataProvider loanProductProvider
     */
    public function it_sets_valid_loan_product_enum_values(?string $loanProduct)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'loan_product' => $loanProduct,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider termRequestedProvider
     */
    public function it_sets_valid_term_requested_enum_values(?string $termRequested)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'term_requested' => $termRequested,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider paymentTermsProvider
     */
    public function it_sets_valid_payment_terms_enum_values(?string $paymentTerms)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'payment_terms' => $paymentTerms,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider residentialStatusProvider
     */
    public function it_sets_valid_residential_status_enum_values(?string $residentialStatus)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'residential_status' => $residentialStatus,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider employmentTypeProvider
     */
    public function it_sets_valid_employment_type_enum_values(?string $employmentType)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'employment_type' => $employmentType,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider creditHistoryProvider
     */
    public function it_sets_valid_credit_history_enum_values(?string $creditHistory)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'credit_history' => $creditHistory,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider businessIncomeVerificationMethodProvider
     */
    public function it_sets_valid_business_income_verification_method_enum_values(?string $businessIncomeVerificationMethod)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'business_income_verification_method' => $businessIncomeVerificationMethod,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider assetTypeProvider
     */
    public function it_sets_valid_asset_type_enum_values(?string $assetType)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'asset_type' => $assetType,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider vendorTypeProvider
     */
    public function it_sets_valid_vendor_type_enum_values(?string $vendorType)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'vendor_type' => $vendorType,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider vehicleConditionProvider
     */
    public function it_sets_valid_vehicle_condition_enum_values(?string $vehicleCondition)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'vehicle_condition' => $vehicleCondition,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanDataProvider
     */
    public function it_sets_valid_previous_bankrupt_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\QuoteSetting $quoteSetting */
        $quoteSetting = FactoryHelpers::factory('quote-settings')->create([
            'previous_bankrupt' => $boolean,
        ]);

        $this
            ->withResourceType('quote-settings')
            ->doRead($quoteSetting->getKey())
            ->assertOk()
            ->assertFetchedOne($quoteSetting)
            ->assertJsonSchema('schemas/quote-setting.show.json');
    }

    public function loanProductProvider(): iterable
    {
        yield 'Consumer Asset' => ['Consumer Asset'];
        yield 'Consumer Unsecured' => ['Consumer Unsecured'];
        yield 'Commercial Asset' => ['Commercial Asset'];
        yield 'Null' => [null];
    }

    public function termRequestedProvider(): iterable
    {
        yield 'Twelve' => ['12'];
        yield 'Twenty Four' => ['24'];
        yield 'Thirty Six' => ['36'];
        yield 'Forty Eight' => ['48'];
        yield 'Sixty' => ['60'];
        yield 'Seventy Two' => ['72'];
        yield 'Eighty Four' => ['84'];
        yield 'Null' => [null];
    }

    public function paymentTermsProvider(): iterable
    {
        yield 'In Arrears' => ['In Arrears'];
        yield 'In Advance' => ['In Advance'];
        yield 'Null' => [null];
    }

    public function residentialStatusProvider(): iterable
    {
        yield 'Boarder' => ['Boarder'];
        yield 'Employer Provided' => ['Employer Provided'];
        yield 'Living With Parents' => ['Living With Parents'];
        yield 'Mortgage - Owner Occupied' => ['Mortgage - Owner Occupied'];
        yield 'Own Outright' => ['Own Outright'];
        yield 'Renter - Agent' => ['Renter - Agent'];
        yield 'Renter - Private' => ['Renter - Private'];
        yield 'Null' => [null];
    }

    public function employmentTypeProvider(): iterable
    {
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
    }

    public function creditHistoryProvider(): iterable
    {
        yield 'No Infringements' => ['No Infringements'];
        yield 'Paid Infringements' => ['Paid Infringements'];
        yield 'Unpaid Infringements' => ['Unpaid Infringements'];
        yield 'Unsure' => ['Unsure'];
        yield 'Null' => [null];
    }

    public function businessIncomeVerificationMethodProvider(): iterable
    {
        yield 'Full Documentation' => ['Full Documentation'];
        yield 'No Documentation' => ['No Documentation'];
        yield 'Self Declaration' => ['Self Declaration'];
        yield 'Null' => [null];
    }

    public function assetTypeProvider(): iterable
    {
        yield 'Motor Vehicle' => ['Motor Vehicle'];
        yield 'Leisure Goods' => ['Leisure Goods'];
        yield 'Heavy Vehicles' => ['Heavy Vehicles'];
        yield 'Agricultural Machinery' => ['Agricultural Machinery'];
        yield 'Yellow Goods' => ['Yellow Goods'];
        yield 'Other Equipment' => ['Other Equipment'];
        yield 'Null' => [null];
    }

    public function vendorTypeProvider(): iterable
    {
        yield 'Dealer' => ['Dealer'];
        yield 'Private Sale' => ['Private Sale'];
        yield 'Refinance' => ['Refinance'];
        yield 'Sale & Buyback' => ['Sale & Buyback'];
        yield 'Pre-Approval' => ['Pre-Approval'];
        yield 'Purchase' => ['Purchase'];
        yield 'Top up' => ['Top up'];
        yield 'Variation' => ['Variation'];
        yield 'Null' => [null];
    }

    public function vehicleConditionProvider(): iterable
    {
        yield 'New' => ['New'];
        yield 'Demo' => ['Demo'];
        yield 'Used' => ['Used'];
        yield 'Null' => [null];
    }

    public function booleanDataProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }
}
