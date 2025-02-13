<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(Person::class, function () {
    it('returns drivers licence in odata endpoint', function () {
        $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
        $person = $application->people()->save(Person::factory()->make([
            'drivers_licence_number' => '123456789',
            'drivers_licence_card_number' => 'AB12345',
            'drivers_licence_state' => 'South Australia',
            'drivers_licence_expiry' => '2025-12-31',
        ]));

        $this
            ->actingAs($user)
            ->getJson("/odata/People/{$person->id}")
            ->assertOk()
            ->tap(fn (TestResponse $r) => expect(json_decode($r->streamedContent()))
                ->drivers_licence_number->toBe('123456789')
                ->drivers_licence_card_number->toBe('AB12345')
                ->drivers_licence_state->toBe('South Australia')
                ->drivers_licence_expiry->toBe('2025-12-31T00:00:00+00:00')
            );
    });
});
