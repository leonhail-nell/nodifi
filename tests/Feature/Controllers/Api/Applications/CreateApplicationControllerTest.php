<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Applications;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Data\Applications\ApplicationData;
use App\Http\Controllers\Api\Application\CreateApplicationController;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationType;
use Bus;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(CreateApplicationController::class, function () {
    it('authorises the endpoint', function () {
        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'template' => ApplicationType::commercialLending()->value,
                'owner_user_id' => $this->resolveActor('admin')->id,
                'group_id' => Group::first()->id,
            ],
            headers: $this->authenticateAs($this->resolveActor('user'))
        )->assertForbidden();
    });

    it('fails with bogus ids', function () {
        $this->actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'template' => 'not a template',
                'owner_user_id' => 'asdf',
                'group_id' => '-123',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'owner_user_id',
                'group_id',
                'template'
            );
    });

    it('creates applications of the given type', function (ApplicationType $applicationType) {
        $this->actor = $this->resolveActor('user');

        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        postJson(
            uri: route('api.v2.applications.store'),
            data: [
                'template' => $applicationType->value,
                'owner_user_id' => $this->actor->id,
                'group_id' => $this->actor->groups->first()->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($applicationType) {
                expect($response)->toHaveDataStructure(ApplicationData::class);
                expect($response->json())
                    ->applicationType->toBe($applicationType->value);
            });

        expect(Application::query()->count())->toBeOne();

        Bus::assertDispatched(CreateFoldersForApplication::class);
    })->with([
        'Commericial Company' => [
            fn () => ApplicationType::commercialCompany(),
        ],

        'Commericial Partership' => [
            fn () => ApplicationType::commercialPartnership(),
        ],

        'Commericial PAYG' => [
            fn () => ApplicationType::commercialPAYGChattelMortgage(),
        ],

        'Commericial Sole Trader' => [
            fn () => ApplicationType::commercialSoleTrader(),
        ],

        'Commericial Trust Individual' => [
            fn () => ApplicationType::commercialTrustIndividualTrustee(),
        ],

        'Commericial Trust Company' => [
            fn () => ApplicationType::commercialTrustCompanyTrustee(),
        ],

        'Commericial Lending' => [
            fn () => ApplicationType::commercialLending(),
        ],
    ]);
});
