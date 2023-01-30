<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Loan;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeds\Lenders\Bits\LendersBaseData;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LoanTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_an_individual_loan()
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create();
        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanLoanTypesProvider
     */
    public function it_sets_valid_loan_type_enum_values(?string $loanType)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'loan_type' => $loanType,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanFinanceForBusinessPurposesProvider
     */
    public function it_sets_valid_finance_for_business_purposes_enum_values(?string $ffbp)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'finance_for_business_purposes' => $ffbp,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanLeadPurposeProvider
     */
    public function it_sets_valid_lead_purpose_enum_values(?string $leadPurpose)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'lead_purpose' => $leadPurpose,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanPaymentFrequencyProvider
     */
    public function it_sets_valid_requested_payment_frequency_enum_values(?string $paymentFrequency)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'requested_payment_frequency' => $paymentFrequency,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanPaymentFrequencyProvider
     */
    public function it_sets_valid_actual_payment_frequency_enum_values(?string $paymentFrequency)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'actual_payment_frequency' => $paymentFrequency,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanTermMonthsProvider
     */
    public function it_sets_valid_quoted_term_months_enum_values(?string $termMonths)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'quoted_term_months' => $termMonths,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanTermMonthsProvider
     */
    public function it_sets_valid_actual_term_months_enum_values(?string $termMonths)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'actual_term_months' => $termMonths,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanTermMonthsProvider
     */
    public function it_sets_valid_requested_term_months_enum_values(?string $termMonths)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'requested_term_months' => $termMonths,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanPaymentTermsProvider
     */
    public function it_sets_valid_quoted_payment_terms_enum_values(?string $paymentTerms)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'quoted_payment_terms' => $paymentTerms,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanPaymentTermsProvider
     */
    public function it_sets_valid_requested_payment_terms_enum_values(?string $paymentTerms)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'requested_payment_terms' => $paymentTerms,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanPaymentTermsProvider
     */
    public function it_sets_valid_actual_payment_terms_enum_values(?string $paymentTerms)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'actual_payment_terms' => $paymentTerms,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanSaleTypeProvider
     */
    public function it_sets_valid_sale_type_enum_values(?string $loanSaleTypeProvider)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'sale_type' => $loanSaleTypeProvider,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanPersonalLoanReasonProvider
     */
    public function it_sets_valid_personal_loan_reason_enum_values(?string $personalLoanReason)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'personal_loan_reason' => $personalLoanReason,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanSelectedLenderQuoteAlgorithmSlugProvider
     */
    public function it_sets_valid_selected_lender_quote_algorithm_slug_enum_values(?string $loanSelectedLenderQuoteAlgorithmSlugProvider)
    {
        /* @var \App\Models\Application\Loan $loan */
        $loan = FactoryHelpers::factory('loans')->state('with-application')->create([
            'selected_lender_quote_algorithm_slug' => $loanSelectedLenderQuoteAlgorithmSlugProvider,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    /**
     * @test
     *
     * @dataProvider actualLenderProvider
     */
    public function it_sets_valid_actual_lender_enum_values(?string $lender)
    {
        $loan = factory(Loan::class)->state('with-application')->create([
            'actual_lender' => $lender,
        ]);

        $this
            ->withResourceType('loans')
            ->doRead($loan->getKey())
            ->assertOk()
            ->assertFetchedOne($loan)
            ->assertJsonSchema('schemas/loan.show.json');
    }

    public function loanLoanTypesProvider(): iterable
    {
        yield 'Asset Finance' => ['Asset Finance'];
        yield 'Property Finance' => ['Property Finance'];
        yield 'Unsecured' => ['Unsecured'];
        yield 'Novated Lease' => ['Novated Lease'];
        yield 'Null' => [null];
    }

    public function loanFinanceForBusinessPurposesProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }

    public function loanLeadPurposeProvider(): iterable
    {
        yield 'Car Loan' => ['Car Loan'];
        yield 'Bike Loan' => ['Bike Loan'];
        yield 'Agricultural Machinery Loan' => ['Agricultural Machinery Loan'];
        yield 'Boat Loan' => ['Boat Loan'];
        yield 'Business Funding' => ['Business Funding'];
        yield 'Caravan Loan' => ['Caravan Loan'];
        yield 'Equipment Loan' => ['Equipment Loan'];
        yield 'Heavy Vehicle Loan' => ['Heavy Vehicle Loan'];
        yield 'Other Loan' => ['Other Loan'];
        yield 'Personal Loan' => ['Personal Loan'];
        yield 'Property Loan' => ['Property Loan'];
        yield 'Yellow Goods Loan' => ['Yellow Goods Loan'];
        yield 'Superannuation' => ['Superannuation'];
        yield 'Self-Managed Super' => ['Self-Managed Super'];
        yield 'Risk Insurance' => ['Risk Insurance'];
        yield 'Share Trading' => ['Share Trading'];
        yield 'WorkCover' => ['WorkCover'];
        yield 'Age Care' => ['Age Care'];
        yield 'Retirement Planning' => ['Retirement Planning'];
        yield 'Investment Strategies' => ['Investment Strategies'];
        yield 'Company Establishment/Structuring' => ['Company Establishment/Structuring'];
        yield 'Social Security (Centrelink)' => ['Social Security (Centrelink)'];
        yield 'Other' => ['Other'];
        yield 'Manual Clone' => ['Manual Clone'];
        yield 'Null' => [null];
    }

    public function loanPaymentFrequencyProvider(): iterable
    {
        yield 'Weekly' => ['Weekly'];
        yield 'Fortnightly' => ['Fortnightly'];
        yield 'Monthly' => ['Monthly'];
        yield 'Annual' => ['Annual'];
        yield 'Null' => [null];
    }

    public function loanTermMonthsProvider(): iterable
    {
        yield '12' => ['12'];
        yield '24' => ['24'];
        yield '36' => ['36'];
        yield '48' => ['48'];
        yield '60' => ['60'];
        yield '72' => ['72'];
        yield '84' => ['84'];
        yield 'Null' => [null];
    }

    public function loanPaymentTermsProvider(): iterable
    {
        yield 'In Arrears' => ['In Arrears'];
        yield 'In Advance' => ['In Advance'];
        yield 'Null' => [null];
    }

    public function loanSaleTypeProvider(): iterable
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

    public function loanPersonalLoanReasonProvider(): iterable
    {
        yield 'Debt Consolidation' => ['Debt Consolidation'];
        yield 'Education' => ['Education'];
        yield 'Funeral Expenses' => ['Funeral Expenses'];
        yield 'Furniture and Appliances' => ['Furniture and Appliances'];
        yield 'Home Improvements' => ['Home Improvements'];
        yield 'Medical Expenses' => ['Medical Expenses'];
        yield 'Motor or Leisure Vehicle' => ['Motor or Leisure Vehicle'];
        yield 'Other' => ['Other'];
        yield 'Solar Energy' => ['Solar Energy'];
        yield 'Tax Debt' => ['Tax Debt'];
        yield 'Travel' => ['Travel'];
        yield 'Repairs' => ['Repairs'];
        yield 'Wedding' => ['Wedding'];
        yield 'Null' => [null];
    }

    public function loanSelectedLenderQuoteAlgorithmSlugProvider(): iterable
    {
        yield 'nod-asset-angle' => ['nod-asset-angle'];
        yield 'nod-asset-anz-edge' => ['nod-asset-anz-edge'];
        yield 'nod-asset-anz-other-wheels' => ['nod-asset-anz-other-wheels'];
        yield 'nod-asset-macquarie' => ['nod-asset-macquarie'];
        yield 'nod-asset-pepper' => ['nod-asset-pepper'];
        yield 'nod-asset-metro' => ['nod-asset-metro'];
        yield 'nod-asset-capital' => ['nod-asset-capital'];
        yield 'nod-asset-first-mac' => ['nod-asset-first-mac'];
        yield 'nod-asset-nab' => ['nod-asset-nab'];
        yield 'nod-asset-westpac' => ['nod-asset-westpac'];
        yield 'nod-asset-plenti' => ['nod-asset-plenti'];
        yield 'nod-asset-pepper-consumer' => ['nod-asset-pepper-consumer'];
        yield 'nod-asset-liberty' => ['nod-asset-liberty'];
        yield 'nod-asset-liberty-commercial' => ['nod-asset-liberty-commercial'];
        yield 'nod-asset-ammf' => ['nod-asset-ammf'];
        yield 'nod-asset-afs' => ['nod-asset-afs'];
        yield 'nod-asset-latitude' => ['nod-asset-latitude'];
        yield 'nod-asset-wisr-auto' => ['nod-asset-wisr-auto'];
        yield 'nod-asset-resimac' => ['nod-asset-resimac'];
        yield 'nod-asset-morris' => ['nod-asset-morris'];
        yield 'nod-personal-wisr' => ['nod-personal-wisr'];
        yield 'api-personal-society-one' => ['api-personal-society-one'];
        yield 'api-personal-plenti' => ['api-personal-plenti'];
        yield 'api-personal-now-finance' => ['api-personal-now-finance'];
        yield 'nod-asset-grow' => ['nod-asset-grow'];
        yield 'nod-asset-flexi-commercial' => ['nod-asset-flexi-commercial'];
        yield 'nod-asset-selfco-leasing' => ['nod-asset-selfco-leasing'];
        yield 'Null' => [null];
    }

    public function actualLenderProvider(): iterable
    {
        foreach (LendersBaseData::DATA as $lender) {
            yield $lender['name'] => [$lender['slug']];
        }
    }
}
