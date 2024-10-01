<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use App\Models\Application\Quote;
use App\Models\Application\QuoteSetting;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('deletes an application quote with everything attached', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->withBid()
        ->create([
            'owner_user_id' => $actor = $this->resolveActor('user'),
        ]);

    $quote = ApplicationQuote::factory()
        ->for($application)
        ->loanCalculator()
        ->lenderComparison()
        ->create();

    Passport::actingAs($actor);

    deleteJson(route('api.v2.applications.enablement.quotes.destroy', [
        'application' => $application->guid,
        'applicationQuote' => $quote->id,
    ]))
        ->assertNoContent();

    assertDatabaseCount(ApplicationQuote::class, 0);
    assertDatabaseCount(Calculator::class, 0);
    assertDatabaseCount(QuoteSetting::class, 0);
    assertDatabaseCount(Quote::class, 0);
});
