<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns lender comparison data for an individual application', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->withBid()
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    $quote = ApplicationQuote::factory()
        ->for($application)
        ->lenderComparison()
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.quotes.show', [
        'application' => $application->guid,
        'applicationQuote' => $quote->id,
    ]))
        ->assertOk()
        ->assertJson([
            'id' => $quote->id,
            'loanCalculator' => null,
            'lenderComparison' => [
                'id' => $quote->lenderComparison->id,
                'showPreferencesAndPriorities' => true,
            ],
        ]);
});

it('returns lender comparison data for a business application', function () {
    $application = Application::factory()
        ->commercialPartnership()
        ->withBid()
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    $quote = ApplicationQuote::factory()
        ->for($application)
        ->lenderComparison()
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.quotes.show', [
        'application' => $application->guid,
        'applicationQuote' => $quote->id,
    ]))
        ->assertOk()
        ->assertJson([
            'id' => $quote->id,
            'loanCalculator' => null,
            'lenderComparison' => [
                'id' => $quote->lenderComparison->id,
                'showPreferencesAndPriorities' => false,
            ],
        ]);
});

it('does not return data for a lender comparison when the quote is a loan calculator', function () {
    $application = Application::factory()
        ->commercialPartnership()
        ->withBid()
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    $quote = ApplicationQuote::factory()
        ->for($application)
        ->loanCalculator()
        ->create();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.enablement.quotes.show', [
        'application' => $application->guid,
        'applicationQuote' => $quote->id,
    ]))
        ->assertOk()
        ->assertJson([
            'id' => $quote->id,
            'loanCalculator' => [
                'id' => $quote->loanCalculator->id,
            ],
            'lenderComparison' => null,
        ]);
});
