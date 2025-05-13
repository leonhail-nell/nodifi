<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\GetSubmissionAcknowledgementsController;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\Lender;
use App\Models\Application\PrivacyDisclosure;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetSubmissionAcknowledgementsController::class, function () {
    it('will display cpd and privacy disclosure and credit guide', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->withLoanSelectedLenderPlentiAsset()
            ->create(['owner_user_id' => ($actor = $this->resolveActor('admin'))->id]);

        $application->loan->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
        ]);

        Connector::factory()->active()->plentiSecured()->create([
            'owner_user_id' => $actor->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.submission-acknowledgements.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                $jsonResponse = $response->json();
                expect($jsonResponse)->toHaveKey('acknowledgements');
                expect($jsonResponse['acknowledgements'])->toHaveCount(2);
                expect($jsonResponse['acknowledgements'][0])
                    ->slug->toBe('cpd');
                expect($jsonResponse['acknowledgements'][1])
                    ->slug->toBe('privacy-disclosure-and-credit-guide-and-quote');
            });
    });

    it('will display bid and privacy disclosure and credit guide', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->withLoanSelectedLenderPlentiAsset()
            ->create(['owner_user_id' => ($actor = $this->resolveActor('user'))->id]);

        $application->loan->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
        ]);

        Connector::factory()->active()->plentiSecured()->create([
            'owner_user_id' => $actor->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.submission-acknowledgements.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                $jsonResponse = $response->json();
                expect($jsonResponse)->toHaveKey('acknowledgements');
                expect($jsonResponse['acknowledgements'])->toHaveCount(2);
                expect($jsonResponse['acknowledgements'][0])
                    ->slug->toBe('bid');
                expect($jsonResponse['acknowledgements'][1])
                    ->slug->toBe('privacy-disclosure-and-credit-guide-and-quote');
            });
    });

    it('returns only bid acknowledgement if privacy is signed', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->withLoanSelectedLenderPlentiAsset()
            ->create(['owner_user_id' => ($actor = $this->resolveActor('user'))->id]);

        $application->loan->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Plenti->value)->value('id'),
        ]);

        Connector::factory()->active()->plentiSecured()->create([
            'owner_user_id' => $actor->id,
        ]);

        Passport::actingAs($actor);

        $application->primaryApplicant()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make([
                'signed_at' => '2023-08-07 16:40:00',
            ])
        );

        getJson(route('api.v2.applications.enablement.submission-acknowledgements.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                $jsonResponse = $response->json();
                expect($jsonResponse)->toHaveKey('acknowledgements');
                expect($jsonResponse['acknowledgements'])->toHaveCount(1);
                expect($jsonResponse['acknowledgements'][0])
                    ->slug->toBe('bid');
            });
    });

    it('displays privacy acknowledgement on commercial', function () {
        $application = Application::factory()
            ->commercialEntity()
            ->withLoanSelectedLenderMorrisAsset()
            ->create(['owner_user_id' => ($actor = $this->resolveActor('user'))->id]);

        $application->loan->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
        ]);

        Connector::factory()->active()->morrisDirect()->create([
            'owner_user_id' => $actor->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.submission-acknowledgements.index', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                $jsonResponse = $response->json();
                expect($jsonResponse['acknowledgements'])->toHaveCount(1);
                expect($jsonResponse['acknowledgements'][0])
                    ->slug->toBe('privacy-disclosure-statements');
            });
    });
});
