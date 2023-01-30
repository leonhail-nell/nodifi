<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LeadTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_leads()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = FactoryHelpers::factory('leads', 2)->create();

        $this
            ->withResourceType('leads')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($lead)
            ->assertJsonSchema('schemas/lead.index.json');
    }

    /**
     * @test
     *
     * @dataProvider applicationTypeDataProvider
     */
    public function it_sets_valid_application_type_enum_values(?string $applicationType)
    {
        /* @var \App\Models\Application\Lead $lead */
        $lead = FactoryHelpers::factory('leads')->create([
            'application_type' => $applicationType,
        ]);

        $this
            ->withResourceType('leads')
            ->doRead($lead->getKey())
            ->assertOk()
            ->assertFetchedOne($lead)
            ->assertJsonSchema('schemas/lead.show.json');
    }

    /**
     * @test
     *
     * @dataProvider loanTypeDataProvider
     */
    public function it_sets_valid_loan_type_enum_values_for_leads(?string $loanType)
    {
        /* @var \App\Models\Application\Lead $lead */
        $lead = FactoryHelpers::factory('leads')->create([
            'loan_type' => $loanType,
        ]);

        $this
            ->withResourceType('leads')
            ->doRead($lead->getKey())
            ->assertOk()
            ->assertFetchedOne($lead)
            ->assertJsonSchema('schemas/lead.show.json');
    }

    /**
     * @test
     *
     * @dataProvider formDataProvider
     */
    public function it_sets_valid_form_enum_values(?string $form)
    {
        /* @var \App\Models\Application\Lead $lead */
        $lead = FactoryHelpers::factory('leads')->create([
            'form' => $form,
        ]);

        $this
            ->withResourceType('leads')
            ->doRead($lead->getKey())
            ->assertOk()
            ->assertFetchedOne($lead)
            ->assertJsonSchema('schemas/lead.show.json');
    }

    /**
     * @test
     *
     * @dataProvider booleanProvider
     */
    public function it_sets_valid_for_business_1_gst_registered_enum_values(?string $boolean)
    {
        /* @var \App\Models\Application\Lead $lead */
        $lead = FactoryHelpers::factory('leads')->create([
            'business_1_gst_registered' => $boolean,
        ]);

        $this
            ->withResourceType('leads')
            ->doRead($lead->getKey())
            ->assertOk()
            ->assertFetchedOne($lead)
            ->assertJsonSchema('schemas/lead.show.json');
    }

    public function applicationTypeDataProvider(): iterable
    {
        yield 'Consumer - Individual' => ['Consumer - Individual'];
        yield 'Consumer - Individual - Non Borrowing Spouse' => ['Consumer - Individual - Non Borrowing Spouse'];
        yield 'Consumer - Joint' => ['Consumer - Joint'];
        yield 'Commercial - Company' => ['Commercial - Company'];
        yield 'Commercial - Partnership' => ['Commercial - Partnership'];
        yield 'Commercial - PAYG Chattel Mortgage' => ['Commercial - PAYG Chattel Mortgage'];
        yield 'Commercial - Sole Trader' => ['Commercial - Sole Trader'];
        yield 'Commercial - Trust - Individual Trustee' => ['Commercial - Trust - Individual Trustee'];
        yield 'Commercial - Trust - Company Trustee' => ['Commercial - Trust - Company Trustee'];
        yield 'Null' => [null];
    }

    public function loanTypeDataProvider(): iterable
    {
        yield 'Asset Finance' => ['Asset Finance'];
        yield 'Property Finance' => ['Property Finance'];
        yield 'Unsecured' => ['Unsecured'];
        yield 'Novated Lease' => ['Novated Lease'];
        yield 'Null' => [null];
    }

    public function formDataProvider(): iterable
    {
        yield 'Start Quote' => ['Start Quote'];
        yield 'Tick n Flick' => ['Tick n Flick'];
        yield 'Scenario' => ['Scenario'];
        yield 'Price My Car' => ['Price My Car'];
        yield 'Dealercell' => ['Dealercell'];
        yield 'Car Buyers' => ['Car Buyers'];
        yield 'Leadify' => ['Leadify'];
        yield 'Null' => [null];
    }

    public function booleanProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }
}
