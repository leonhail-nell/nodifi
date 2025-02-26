<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\UpdatePayoutDetailsController;

use App\Models\Application\Application;

use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Enablement');

describe(UpdatePayoutDetailsController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(route(
            name: 'api.v2.applications.enablement.payout-details.update',
            parameters: ['application' => Application::factory()->create()->guid]
        ))->assertUnauthorized();
    });

    it('updates the payout details successfully', function () {
        $application = Application::factory()->withLoan()->create([
            'owner_user_id' => $this->resolveActor('user')->id,
        ]);

        patchJson(
            uri: route(
                name: 'api.v2.applications.enablement.payout-details.update',
                parameters: ['application' => $application->guid]
            ),
            data: [
                'quotedPayoutAmount' => 1456,
                'quotedPayoutExpiryDate' => '2025-01-01',
                'actualPayoutAmount' => 800.50,
                'actualPayoutDate' => '2024-01-01',
            ],
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response->json())
                    ->payoutQuote->value->toBe('1456.00')
                    ->actualPayoutAmount->value->toBe('800.50')
                    ->payoutExpiry->toBe('2025-01-01')
                    ->actualPayoutDate->toBe('2024-01-01')
            );
    });
});
