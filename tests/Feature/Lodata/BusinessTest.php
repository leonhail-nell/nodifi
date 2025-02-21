<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(Business::class.'-Lodata', function () {
    it('can get business with dates', function () {
        $application = Application::factory()->owned($user = $this->resolveActor('user'))->create();
        $business = $application->businesses()->save(Business::factory()->make([
            'date_registered_abn' => '2021-01-01',
            'date_registered_gst' => '2021-01-01',
        ]));

        $this
            ->actingAs($user)
            ->getJson("/odata/Business/{$business->id}")
            ->assertOk()
            ->tap(fn (TestResponse $r) => expect(json_decode($r->streamedContent()))
                ->date_registered_abn->toBe('2021-01-01T00:00:00+00:00')
                ->date_registered_gst->toBe('2021-01-01T00:00:00+00:00')
            );
    });
});
