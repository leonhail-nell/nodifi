<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Loan;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Database\Seeders\Lenders\LendersBaseData;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns an individual loan', function () {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create();

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
});

it('sets valid loan type enum values', function (?string $loanType) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'loan_type' => $loanType,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanTypesProvider');

it('sets valid finance for business purposes enum values', function (?string $ffbp) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'finance_for_business_purposes' => $ffbp,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanFinanceForBusinessPurposesProvider');

it('sets valid lead purpose enum values', function (?string $leadPurpose) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'lead_purpose' => $leadPurpose,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanLeadPurposeProvider');

it('sets valid requested payment frequency enum values', function (?string $paymentFrequency) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'requested_payment_frequency' => $paymentFrequency,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanPaymentFrequencyProvider');

it('sets valid actual payment frequency enum values', function (?string $paymentFrequency) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'actual_payment_frequency' => $paymentFrequency,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanPaymentFrequencyProvider');

it('sets valid quoted term months enum values', function (?string $termMonths) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'quoted_term_months' => $termMonths,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanTermMonthsProvider');

it('sets valid actual term months enum values', function (?string $termMonths) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'actual_term_months' => $termMonths,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanTermMonthsProvider');

it('sets valid requested term months enum values', function (?string $termMonths) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'requested_term_months' => $termMonths,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanTermMonthsProvider');

it('sets valid quoted payment terms enum values', function (?string $paymentTerms) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'quoted_payment_terms' => $paymentTerms,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanPaymentTermsProvider');

it('sets valid requested payment terms enum values', function (?string $paymentTerms) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'requested_payment_terms' => $paymentTerms,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanPaymentTermsProvider');

it('sets valid actual payment terms enum values', function (?string $paymentTerms) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'actual_payment_terms' => $paymentTerms,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanPaymentTermsProvider');

it('sets valid sale type enum values', function (?string $loanSaleTypeProvider) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'sale_type' => $loanSaleTypeProvider,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanSaleTypeProvider');

it('sets valid personal loan reason enum values', function (?string $personalLoanReason) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'personal_loan_reason' => $personalLoanReason,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanPersonalLoanReasonProvider');

it('sets valid selected lender quote algorithm slug enum values', function (
    ?string $loanSelectedLenderQuoteAlgorithmSlugProvider,
) {
    /** @var \App\Models\Application\Loan $loan */
    $loan = Loan::factory()->withApplication()->create([
        'selected_lender_quote_algorithm_slug' => $loanSelectedLenderQuoteAlgorithmSlugProvider,
    ]);

    $this
        ->withResourceType('loans')
        ->doRead($loan->getKey())
        ->assertOk()
        ->assertFetchedOne($loan)
        ->assertJsonSchema('schemas/loan.show.json');
})->with('loanSelectedLenderQuoteAlgorithmSlugProvider');

dataset('loanTypesProvider', function () {
    yield 'Asset Finance' => ['Asset Finance'];

    yield 'Property Finance' => ['Property Finance'];

    yield 'Unsecured' => ['Unsecured'];

    yield 'Novated Lease' => ['Novated Lease'];

    yield 'Null' => [null];
});

dataset('loanFinanceForBusinessPurposesProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});

dataset('loanLeadPurposeProvider', function () {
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
});

dataset('loanPaymentFrequencyProvider', function () {
    yield 'Weekly' => ['Weekly'];

    yield 'Fortnightly' => ['Fortnightly'];

    yield 'Monthly' => ['Monthly'];

    yield 'Annual' => ['Annual'];

    yield 'Null' => [null];
});

dataset('loanTermMonthsProvider', function () {
    yield '12' => ['12'];

    yield '24' => ['24'];

    yield '36' => ['36'];

    yield '48' => ['48'];

    yield '60' => ['60'];

    yield '72' => ['72'];

    yield '84' => ['84'];

    yield 'Null' => [null];
});

dataset('loanPaymentTermsProvider', function () {
    yield 'In Arrears' => ['In Arrears'];

    yield 'In Advance' => ['In Advance'];

    yield 'Null' => [null];
});

dataset('loanSaleTypeProvider', function () {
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

dataset('loanPersonalLoanReasonProvider', function () {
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
});

dataset('loanSelectedLenderQuoteAlgorithmSlugProvider', function () {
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

    yield 'nod-asset-dynamoney' => ['nod-asset-dynamoney'];

    yield 'nod-asset-flexi-commercial' => ['nod-asset-flexi-commercial'];

    yield 'nod-asset-selfco-leasing' => ['nod-asset-selfco-leasing'];

    yield 'Null' => [null];
});

dataset('actualLenderProvider', function () {
    foreach (LendersBaseData::DATA as $lender) {
        yield $lender['name'] => [$lender['slug']];
    }
});
