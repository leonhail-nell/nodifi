<?php

declare(strict_types=1);

use App\Enums\QuoteType;
use App\Models\Application\QuoteSetting;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, MakesJsonApiRequests::class);

it('only returns standalone quote settings', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    [$standalone] = QuoteSetting::factory()->times(2)->sequence(
        ['quote_type' => QuoteType::Standalone, 'name' => 'The Standalone One', 'user_id' => $user->getKey()],
        ['quote_type' => QuoteType::Application, 'name' => 'The Application One', 'user_id' => $user->getKey()],
    )->create();

    $this
        ->withResourceType('quote-settings')
        ->doSearch()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('data.0.id', $standalone->getKey())
            ->where('data.0.attributes.name', 'The Standalone One')
            ->etc()
        );
});
