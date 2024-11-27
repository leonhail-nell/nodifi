<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Events\Application\Updated;
use App\Events\Bid\GeneratedPdf;
use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\User;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksGuzzle;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

class GenerateBidPDFServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MocksGuzzle;

    /** @test */
    public function it_can_get_generate_bid_pdf_details(): void
    {
        Event::fake([GeneratedPdf::class, Updated::class]);

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        /** @var \App\User $user */
        Passport::actingAs($user = User::factory()->active()->create([
            'username' => 'testing.bidbroker.065099',
        ]));

        $user->userSetting->update([
            'can_use_document_data_via_mycrm' => false,
        ]);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->consumerIndividual()->create([
            'owner_user_id' => $user->id,
        ]);

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );
        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );
        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
            ])
        );

        $this
            ->patchJson(route('api:v1:applications.update', [
                $application->id,
                'run-bid',
                'include' => 'bid',
            ]), [
                'data' => [
                    'type' => 'applications',
                    'id' => (string) $application->id,
                ],
            ], $this->authenticateAs($user))
            ->assertOk()
            ->assertJsonSchema('schemas/services/generate-bid-pdf.json');
    }
}
