<?php

declare(strict_types=1);

use App\Enablement\Data\Responses\ContactInformationData;
use App\Enablement\Enums\SmsDocuments;
use App\Enablement\Http\Controllers\GetRecipientsController;
use App\Models\Application\Application;
use App\Models\Application\BrokerAcknowledgement;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetRecipientsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->commercialIndividual()->create([
            'owner_user_id' => ($this->resolveActor('user'))->id,
        ]);

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('returns the interested parties for consumer applications', function () {
        $application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructureInCollection(ContactInformationData::class)
                    ->and($response->json())
                    ->toHaveCount(2);
            });
    });

    it('returns all related people for commercial applications', function () {
        $application = Application::factory()->commercialTrustIndividualTrustee()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructureInCollection(ContactInformationData::class)
                    ->and($response->json())
                    ->toHaveCount(3);
            });
    });

    it('does not return orphaned people', function () {
        $application = Application::factory()->commercialTrustIndividualTrustee()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        $application->people()->save(Person::factory()->create());

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructureInCollection(ContactInformationData::class)
                    ->and($response->json())
                    ->toHaveCount(3);
            });
    });

    it('returns all applicants for commercial individual applications', function () {
        $application = Application::factory()->commercialIndividual()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        $loan = $application->loan;

        $secondPerson = $application->people()->save(
            Person::factory()->secondaryPerson()->make()
        );

        $part = $application->parts()->save(
            Part::factory()->individualPriority2()->make()
        );

        $part->parent()->associate($loan);
        $part->child()->associate($secondPerson);
        $part->save();

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructureInCollection(ContactInformationData::class)
                    ->and($response->json())
                    ->toHaveCount(2);
            });
    });

    it('returns existing privacy documents', function () {
        $application = Application::factory()->commercialTrustIndividualTrustee()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        $application->people()->first()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->current()->make([
                'id' => '123456789',
            ])
        );

        $application->people()->first()->privacyDisclosures()->save(
            PrivacyDisclosure::factory()->expired()->make([
                'id' => '123456788',
            ])
        );

        $application->people()->first()->brokerAcknowledgements()->save(
            BrokerAcknowledgement::factory()->current()->make([
                'id' => '987654321',
            ])
        );

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json('0.currentDocuments'))
                    ->toHaveCount(2)
                    ->and($response->json('0.currentDocuments.0'))
                    ->id->toBe('123456789')
                    ->type->toBe(SmsDocuments::PrivacyAndOrCreditGuideAndQuote->value)
                    ->url->toBeUrl()
                    ->and($response->json('0.currentDocuments.1'))
                    ->id->toBe('987654321')
                    ->type->toBe(SmsDocuments::BrokerAcknowledgement->value)
                    ->url->toBeUrl();
            });
    });
});
