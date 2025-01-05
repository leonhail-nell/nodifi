<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Group;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\Bus;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    HasPayloads::class,
    MakesJsonApiRequests::class,
);

it('allows a guest to create an application', function (): void {
    Bus::fake([
        CreateFoldersForApplication::class,
    ]);

    $this
        ->withResourceType('applications')
        ->doCreate($this->payload('create-application', [
            'group' => (string) Group::value('id'),
        ]), [], $this->authenticateAsGuest())
        ->assertStatusCode(201);
});

it('allows a guest to access their guest application with a guid key', function (): void {
    $application = Application::factory()->guest()->create();

    $this
        ->withResourceType('applications')
        ->doRead($application->id, [
            'key' => [
                'guid' => $application->guid,
            ],
        ], $this->authenticateAsGuest())
        ->assertFetchedOne($application);
});

it('disallows a guest to access a guest application with an invalid guid key', function (): void {
    $application = Application::factory()->guest()->create();

    $this
        ->withResourceType('applications')
        ->doRead($application->id, [
            'key' => [
                'guid' => 'this-guid-is-invalid',
            ],
        ], $this->authenticateAsGuest())
        ->assertStatusCode(403);
});

it('disallows a guest to access a guest application without a guid key', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->guest()->create();

    $this
        ->withResourceType('applications')
        ->doRead($application->id, [], $this->authenticateAsGuest())
        ->assertStatusCode(400);
});

it('disallows guest access to an application that is owned by a user', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->create();

    $this
        ->withResourceType('applications')
        ->doRead($application->id, [
            'key' => [
                'guid' => $application->guid,
            ],
        ], $this->authenticateAsGuest())
        ->assertForbidden();
});

it('requires a valid guest token in order to create a guest application', function (): void {
    // No bearer token
    $this
        ->withResourceType('applications')
        ->doCreate([])->assertUnauthorized();

    // Invalid bearer token
    $this
        ->withResourceType('applications')
        ->doCreate([], [], [
            'Authorization' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIyMzgiLCJqdGkiOiJhMjNiMDIyMTdiNTdjMWI1M2NiYTM5MTAzMGQyMTA3NjU5NmIxNTRmMmQ4YWY3ODJmY2EwYTJhOWE4NGZlNjEyYTkzYmNlYjc4MzcwODQ0ZSIsImlhdCI6MTY0MzM0MzI4NiwibmJmIjoxNjQzMzQzMjg2LCJleHAiOjE2NDM0Mjk2ODQsInN1YiI6IiIsInNjb3BlcyI6W119.aNJeYx_WUaGL5WRpRsQOjbZBN4DfzP7g8R2vWzLyo2y4LBN_6NxHVOWuj-N9gwn384LruuLo5K_hGI1nhdeQtqlysTVqQcADNhBjEE1AbbPHZgDXZxs_2pEdmMwekH4ST7RSgbliaI1D4fURYRGP3fCTj6m5Xc_TOaCDMUQSj_tvgiz-JGWFkF08j5vDhpvI6eh04stzY4Vrq3oGo6V6ajyX1Xr-er4wc000ADeKfiwoiVnMaUZdfVkaomPR7XXcqlyPaXr5IlUjYW4-2mKtyqOUc_UoyYBYIy47jRwyrzOiNsaM3zG2R49blFnpLurqbz3HMrLT_hgDuYQiPMFzlGuDAHuKnSU_crotq0q6qSFwQelLzmXtmvbraXhoSEupSCgYV-TYiHwEOOMGoHZkl2ZFPDbOA6Kmb_uljM8z6y_Y7sRk0MgYaXpbwSn14JlPaDQ3YQicsFR9ZEOahnrtDOlciJEPvJ6b6-AP9WBEQeOfLRlW9tm1sQCvfVF633X2rMx0cceWeLuF4ozmzQYV1shhdg97PldBwnMK3SezplBph43MwocHptymKLG1KWVa4Dz0U5nwB29PUgS-pAAzoZuH1mMxfYjD0zTQzJHpj2LaHWpnFsseJxALbb7FN3lBk9eKwi11Sg4lUIRp_MPqKpE39Bmkh3kY9onmP7NFa-E',
        ])
        ->assertUnauthorized();
});

it('cannot access guest apps that are older than seven days', function () {
    $this->travelTo('2024-01-01 00:00:00');

    $application = Application::factory()->guest()->create();
    $ownedApplication = Application::factory()->owned($user = $this->resolveActor('user'))->create();

    $this->travelTo('2024-01-07 23:59:59');

    $this
        ->withResourceType('applications')
        ->doRead($application->id, [
            'key' => [
                'guid' => $application->guid,
            ],
        ], $this->authenticateAsGuest())
        ->assertFetchedOne($application);

    $this->travelTo('2024-01-08 00:00:01');

    $this
        ->withResourceType('applications')
        ->doRead($application->id, [
            'key' => [
                'guid' => $application->guid,
            ],
        ], $this->authenticateAsGuest())
        ->assertForbidden();

    $this
        ->withResourceType('applications')
        ->doRead($application->id, [
            'key' => [
                'guid' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    $this
        ->withResourceType('applications')
        ->doRead($ownedApplication->id, [
            'key' => [
                'guid' => $ownedApplication->guid,
            ],
        ], $this->authenticateAs($user))
        ->assertOk();

    $this
        ->withResourceType('applications')
        ->doRead($ownedApplication->id, $this->authenticateAs($user))
        ->assertOk();
});
