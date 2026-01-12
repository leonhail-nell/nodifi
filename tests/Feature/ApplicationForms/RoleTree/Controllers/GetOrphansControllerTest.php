<?php

declare(strict_types=1);

use App\ApplicationForms\RoleTree\Data\Responses\OrphanEntityData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

it('returns orphaned people and businesses', function () {
    // Create orphaned entities
    $orphanedPerson = Person::factory()->for($this->application)->create();
    $orphanedBusiness = Business::factory()->for($this->application)->create();

    // Create attached entities (should not appear)
    Person::factory()->for($this->application)->director()->create();
    Business::factory()->for($this->application)->primaryCompanyBusiness()->create();

    getJson(
        uri: route('api.v2.applications.forms.role-tree.orphans.index', [
            'application' => $this->application->guid,
        ]),
        headers: $this->authenticateAsActor()
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($orphanedPerson, $orphanedBusiness) {
            expect($response->json())->toHaveCount(2);

            expect($response)->toHaveDataStructureInCollection(OrphanEntityData::class);

            $ids = collect($response->json())->pluck('id')->toArray();
            expect($ids)->toContain((string) $orphanedPerson->id);
            expect($ids)->toContain((string) $orphanedBusiness->id);
        });
});

it('returns empty array when no orphans exist', function () {
    Person::factory()->for($this->application)->director()->create();
    Business::factory()->for($this->application)->primaryCompanyBusiness()->create();

    getJson(
        uri: route('api.v2.applications.forms.role-tree.orphans.index', [
            'application' => $this->application->guid,
        ]),
        headers: $this->authenticateAsActor()
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())->toHaveCount(0);
        });
});

it('includes correct details for person orphans', function () {
    $person = Person::factory()->for($this->application)->create([
        'mobile_phone' => '0412345678',
        'email' => 'test@example.com',
    ]);

    getJson(
        uri: route('api.v2.applications.forms.role-tree.orphans.index', [
            'application' => $this->application->guid,
        ]),
        headers: $this->authenticateAsActor()
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person) {
            $data = collect($response->json())->firstWhere('id', (string) $person->id);

            expect($data)->not->toBeNull();
            expect($data['entityType']['id'])->toBe(Kinds\Person::individual()->value);
            expect($data['phone'])->toBe('0412345678');
            expect($data['email'])->toBe('test@example.com');
            expect($data['abn'])->toBeNull();
            expect($data['acn'])->toBeNull();
        });
});

it('includes correct details for business orphans', function () {
    $business = Business::factory()->for($this->application)->commercialCompany()->create([
        'abn_number' => '12345678901',
        'acn_number' => '123456789',
    ]);

    getJson(
        uri: route('api.v2.applications.forms.role-tree.orphans.index', [
            'application' => $this->application->guid,
        ]),
        headers: $this->authenticateAsActor()
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($business) {
            $data = collect($response->json())->firstWhere('id', (string) $business->id);

            expect($data)->not->toBeNull();
            expect($data['entityType']['id'])->toBe(Kinds\Business::company()->value);
            expect($data['phone'])->toBeNull();
            expect($data['email'])->toBeNull();
            expect($data['abn'])->toBe('12345678901');
            expect($data['acn'])->toBe('123456789');
        });
});
