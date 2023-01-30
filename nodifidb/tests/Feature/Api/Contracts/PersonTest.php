<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class PersonTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_people()
    {
        /** @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people', 2)->create();

        $this
            ->withResourceType('people')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($people)
            ->assertJsonSchema('schemas/person.index.json');
    }

    /**
     * @test
     *
     * @dataProvider medicareColourOfCardProvider
     */
    public function it_sets_valid_medicare_colour_of_card_enum_values(?string $colour)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'medicare_colour_of_card' => $colour,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider validCountriesDataProvider
     */
    public function it_sets_valid_passport_country_of_issue_enum_values(?string $country)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'passport_country_of_issue' => $country,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider lenderPepperResidencyDataProvider
     */
    public function it_sets_valid_lender_pepper_residency_enum_values(?string $lenderPepperResidency)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'lender_pepper_residency' => $lenderPepperResidency,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider lenderPepperPurposeDataProvider
     */
    public function it_sets_valid_lender_pepper_purpose_enum_values(?string $lenderPepperPurpose)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'lender_pepper_purpose' => $lenderPepperPurpose,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider lenderPepperTermSuitDataProvider
     */
    public function it_sets_valid_lender_pepper_term_suit_enum_values(?string $lenderPepperTermSuit)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'lender_pepper_term_suit' => $lenderPepperTermSuit,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider lenderPepperChangeExpectedDataProvider
     */
    public function it_sets_valid_lender_pepper_change_expected_enum_values(?string $lenderPepperChangeExpected)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'lender_pepper_change_expected' => $lenderPepperChangeExpected,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider lenderPepperBalloonPaymentDataProvider
     */
    public function it_sets_valid_lender_pepper_balloon_payment_enum_values(?string $lenderPepperBalloonPayment)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'lender_pepper_balloon_payment' => $lenderPepperBalloonPayment,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider lenderPepperReducedPaymentDataProvider
     */
    public function it_sets_valid_lender_pepper_reduced_payment_enum_values(?string $lenderPepperReducedPayment)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'lender_pepper_reduced_payment' => $lenderPepperReducedPayment,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider lenderPepperResponseDataProvider
     */
    public function it_sets_valid_lender_pepper_response_payment_enum_values(?string $lenderPepperResponse)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'lender_pepper_response' => $lenderPepperResponse,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     *
     * @dataProvider lenderPepperRelationshipDataProvider
     */
    public function it_sets_valid_lender_pepper_relationship_payment_enum_values(?string $lenderPepperRelationship)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'lender_pepper_relationship' => $lenderPepperRelationship,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    public function medicareColourOfCardProvider(): iterable
    {
        yield 'Green' => ['Green'];
        yield 'Blue' => ['Blue'];
        yield 'Yellow' => ['Yellow'];
        yield 'Null' => [null];
    }

    public function validCountriesDataProvider(): iterable
    {
        yield 'Australia' => ['Australia'];
        yield 'New Zealand' => ['New Zealand'];
        yield 'South Korea' => ['South Korea'];
        yield 'Null' => [null];
    }

    public function lenderPepperResidencyDataProvider(): iterable
    {
        yield 'Citizen' => ['Citizen'];
        yield 'PR' => ['PR'];
        yield 'Other' => ['Other'];
        yield 'Null' => [null];
    }

    public function lenderPepperPurposeDataProvider(): iterable
    {
        yield 'Purchase the asset' => ['Purchase the asset'];
        yield 'Purchase the asset plus finance insurances' => ['Purchase the asset plus finance insurances'];
        yield 'Refinance loan on the asset' => ['Refinance loan on the asset'];
        yield 'Refinance loan on the asset plus finance insurances' => ['Refinance loan on the asset plus finance insurances'];
        yield 'Null' => [null];
    }

    public function lenderPepperTermSuitDataProvider(): iterable
    {
        yield 'Want the maximum amount of time with the minimum repayment' => ['Want the maximum amount of time with the minimum repayment'];
        yield 'Want to be able to pay off the loan over the selected term as it suits my budget' => ['Want to be able to pay off the loan over the selected term as it suits my budget'];
        yield 'I want to pay off the loan as quickly as possible (and acknowledge that fees and charges apply for early payout of the loan)' => ['I want to pay off the loan as quickly as possible (and acknowledge that fees and charges apply for early payout of the loan)'];
        yield 'I will be looking to sell the car/ trade in at the end of the loan term' => ['I will be looking to sell the car/ trade in at the end of the loan term'];
        yield 'Other' => ['Other'];
        yield 'Null' => [null];
    }

    public function lenderPepperChangeExpectedDataProvider(): iterable
    {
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
    }

    public function lenderPepperBalloonPaymentDataProvider(): iterable
    {
        yield 'Payout' => ['Payout'];
        yield 'Refinance the loan' => ['Refinance the loan'];
        yield 'Sell the asset' => ['Sell the asset'];
        yield 'Trade in for a new vehicle' => ['Trade in for a new vehicle'];
        yield 'Null' => [null];
    }

    public function lenderPepperReducedPaymentDataProvider(): iterable
    {
        yield 'Reduced Repayments' => ['Reduced Repayments'];
        yield 'Lower Interest Rate' => ['Lower Interest Rate'];
        yield 'Dissatisfied with other lender' => ['Dissatisfied with other lender'];
        yield 'End of current loan term and wanting to extend loan term' => ['End of current loan term and wanting to extend loan term'];
        yield 'Other' => ['Other'];
        yield 'Null' => [null];
    }

    public function lenderPepperResponseDataProvider(): iterable
    {
        yield 'Pension' => ['Pension'];
        yield 'Superannuation' => ['Superannuation'];
        yield 'Income from other investments' => ['Income from other investments'];
        yield 'Co-applicant’s income' => ['Co-applicant’s income'];
        yield 'Other' => ['Other'];
        yield 'Null' => [null];
    }

    public function lenderPepperRelationshipDataProvider(): iterable
    {
        yield 'De Facto' => ['De Facto'];
        yield 'Spouse' => ['Spouse'];
        yield 'Null' => [null];
    }
}
