<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Person;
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

it('returns the paginated list of people', function (): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->times(2)->create();

    $this
        ->withResourceType('people')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($people)
        ->assertJsonSchema('schemas/person.index.json');
});

it('sets valid medicare colour of card enum values', function (?string $colour): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'medicare_colour_of_card' => $colour,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('medicareColourOfCardProvider');

it('sets valid passport country of issue enum values', function (?string $country): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'passport_country_of_issue' => $country,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('validCountriesDataProvider');

it('sets valid lender pepper residency enum values', function (?string $lenderPepperResidency): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'lender_pepper_residency' => $lenderPepperResidency,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('lenderPepperResidencyDataProvider');

it('sets valid lender pepper purpose enum values', function (?string $lenderPepperPurpose): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'lender_pepper_purpose' => $lenderPepperPurpose,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('lenderPepperPurposeDataProvider');

it('sets valid lender pepper term suit enum values', function (?string $lenderPepperTermSuit): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'lender_pepper_term_suit' => $lenderPepperTermSuit,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('lenderPepperTermSuitDataProvider');

it('sets valid lender pepper change expected enum values', function (?string $lenderPepperChangeExpected): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'lender_pepper_change_expected' => $lenderPepperChangeExpected,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('lenderPepperChangeExpectedDataProvider');

it('sets valid lender pepper balloon payment enum values', function (?string $lenderPepperBalloonPayment): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'lender_pepper_balloon_payment' => $lenderPepperBalloonPayment,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('lenderPepperBalloonPaymentDataProvider');

it('sets valid lender pepper reduced payment enum values', function (?string $lenderPepperReducedPayment): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'lender_pepper_reduced_payment' => $lenderPepperReducedPayment,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('lenderPepperReducedPaymentDataProvider');

it('sets valid lender pepper response payment enum values', function (?string $lenderPepperResponse): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'lender_pepper_response' => $lenderPepperResponse,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('lenderPepperResponseDataProvider');

it('sets valid lender pepper relationship payment enum values', function (?string $lenderPepperRelationship): void {
    /** @var \App\Models\Application\Person $people */
    $people = Person::factory()->create([
        'lender_pepper_relationship' => $lenderPepperRelationship,
    ]);

    $this
        ->withResourceType('people')
        ->doRead($people->getKey())
        ->assertOk()
        ->assertFetchedOne($people)
        ->assertJsonSchema('schemas/person.show.json');
})->with('lenderPepperRelationshipDataProvider');

dataset('medicareColourOfCardProvider', function () {
    yield 'Green' => ['Green'];

    yield 'Blue' => ['Blue'];

    yield 'Yellow' => ['Yellow'];

    yield 'Null' => [null];
});

dataset('validCountriesDataProvider', function () {
    yield 'Australia' => ['Australia'];

    yield 'New Zealand' => ['New Zealand'];

    yield 'South Korea' => ['South Korea'];

    yield 'Null' => [null];
});

dataset('lenderPepperResidencyDataProvider', function () {
    yield 'Citizen' => ['Citizen'];

    yield 'PR' => ['PR'];

    yield 'Other' => ['Other'];

    yield 'Null' => [null];
});

dataset('lenderPepperPurposeDataProvider', function () {
    yield 'Purchase the asset' => ['Purchase the asset'];

    yield 'Purchase the asset plus finance insurances' => ['Purchase the asset plus finance insurances'];

    yield 'Refinance loan on the asset' => ['Refinance loan on the asset'];

    yield 'Refinance loan on the asset plus finance insurances' => ['Refinance loan on the asset plus finance insurances'];

    yield 'Null' => [null];
});

dataset('lenderPepperTermSuitDataProvider', function () {
    yield 'Want the maximum amount of time with the minimum repayment' => ['Want the maximum amount of time with the minimum repayment'];

    yield 'Want to be able to pay off the loan over the selected term as it suits my budget' => ['Want to be able to pay off the loan over the selected term as it suits my budget'];

    yield 'I want to pay off the loan as quickly as possible (and acknowledge that fees and charges apply for early payout of the loan)' => ['I want to pay off the loan as quickly as possible (and acknowledge that fees and charges apply for early payout of the loan)'];

    yield 'I will be looking to sell the car/ trade in at the end of the loan term' => ['I will be looking to sell the car/ trade in at the end of the loan term'];

    yield 'Other' => ['Other'];

    yield 'Null' => [null];
});

dataset('lenderPepperChangeExpectedDataProvider', function () {
    yield 'End of employment contract/ loss of employment' => ['End of employment contract/ loss of employment'];

    yield 'Leaving employment' => ['Leaving employment'];

    yield 'Increased debt repayment for a new/ existing loan' => ['Increased debt repayment for a new/ existing loan'];

    yield 'Large expenditure' => ['Large expenditure'];

    yield 'Medical treatment/ illness' => ['Medical treatment/ illness'];

    yield 'Extended unpaid leave (e.g. study or parental leave)' => ['Extended unpaid leave (e.g. study or parental leave)'];

    yield 'Change to family situation' => ['Change to family situation'];

    yield 'Retirement' => ['Retirement'];

    yield 'Buying a house' => ['Buying a house'];

    yield 'Other (please give details along with management strategy)' => ['Other (please give details along with management strategy)'];

    yield 'Null' => [null];
});

dataset('lenderPepperBalloonPaymentDataProvider', function () {
    yield 'Payout' => ['Payout'];

    yield 'Refinance the loan' => ['Refinance the loan'];

    yield 'Sell the asset' => ['Sell the asset'];

    yield 'Trade in for a new vehicle' => ['Trade in for a new vehicle'];

    yield 'Null' => [null];
});

dataset('lenderPepperReducedPaymentDataProvider', function () {
    yield 'Reduced Repayments' => ['Reduced Repayments'];

    yield 'Lower Interest Rate' => ['Lower Interest Rate'];

    yield 'Dissatisfied with other lender' => ['Dissatisfied with other lender'];

    yield 'End of current loan term and wanting to extend loan term' => ['End of current loan term and wanting to extend loan term'];

    yield 'Other' => ['Other'];

    yield 'Null' => [null];
});

dataset('lenderPepperResponseDataProvider', function () {
    yield 'Pension' => ['Pension'];

    yield 'Superannuation' => ['Superannuation'];

    yield 'Income from other investments' => ['Income from other investments'];

    yield 'Co-applicant’s income' => ['Co-applicant’s income'];

    yield 'Other' => ['Other'];

    yield 'Null' => [null];
});

dataset('lenderPepperRelationshipDataProvider', function () {
    yield 'De Facto' => ['De Facto'];

    yield 'Spouse' => ['Spouse'];

    yield 'Null' => [null];
});
