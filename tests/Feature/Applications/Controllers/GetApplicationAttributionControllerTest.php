<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Application\GetApplicationAttributionController;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->actor = $this->resolveActor('user');
});

describe(GetApplicationAttributionController::class, function () {
    it('returns attribution data for application with lead', function () {
        $application = Application::factory()
            ->owned($this->actor)
            ->create();

        Lead::factory()->create([
            'application_id' => $application->id,
            'utm_source' => 'google',
            'utm_medium' => 'cpc',
            'utm_campaign' => 'summer_sale',
            'utm_term' => 'finance',
            'utm_content' => 'banner-1',
            'gclid' => 'test-gclid-123',
        ]);

        getJson(
            uri: route('api.v2.applications.attribution', ['application' => $application->guid]),
            headers: $this->authenticateAs($this->actor),
        )
            ->assertOk()
            ->assertJson([
                'utmSource' => 'google',
                'utmMedium' => 'cpc',
                'utmCampaign' => 'summer_sale',
                'utmTerm' => 'finance',
                'utmContent' => 'banner-1',
                'clickIdType' => 'Google',
                'clickIdValue' => 'test-gclid-123',
            ])
            ->assertJsonPath('createdAt', fn ($value) => $value !== null);
    });

    it('returns null attribution for application without lead', function () {
        $application = Application::factory()
            ->owned($this->actor)
            ->create();

        getJson(
            uri: route('api.v2.applications.attribution', ['application' => $application->guid]),
            headers: $this->authenticateAs($this->actor),
        )
            ->assertOk()
            ->assertJson([
                'utmSource' => null,
                'utmMedium' => null,
                'utmCampaign' => null,
                'utmTerm' => null,
                'utmContent' => null,
                'clickIdType' => null,
                'clickIdValue' => null,
            ])
            ->assertJsonPath('createdAt', fn ($value) => $value !== null);
    });

    it('returns facebook click id when present', function () {
        $application = Application::factory()
            ->owned($this->actor)
            ->create();

        Lead::factory()->create([
            'application_id' => $application->id,
            'fbclid' => 'fb-click-id-456',
        ]);

        getJson(
            uri: route('api.v2.applications.attribution', ['application' => $application->guid]),
            headers: $this->authenticateAs($this->actor),
        )
            ->assertOk()
            ->assertJson([
                'clickIdType' => 'Facebook',
                'clickIdValue' => 'fb-click-id-456',
            ]);
    });

    it('returns microsoft ads click id when present', function () {
        $application = Application::factory()
            ->owned($this->actor)
            ->create();

        Lead::factory()->create([
            'application_id' => $application->id,
            'msclkid' => 'ms-click-id-789',
        ]);

        getJson(
            uri: route('api.v2.applications.attribution', ['application' => $application->guid]),
            headers: $this->authenticateAs($this->actor),
        )
            ->assertOk()
            ->assertJson([
                'clickIdType' => 'Microsoft Ads',
                'clickIdValue' => 'ms-click-id-789',
            ]);
    });

    it('returns linkedin click id when present', function () {
        $application = Application::factory()
            ->owned($this->actor)
            ->create();

        Lead::factory()->create([
            'application_id' => $application->id,
            'li_fat_id' => 'linkedin-id-101',
        ]);

        getJson(
            uri: route('api.v2.applications.attribution', ['application' => $application->guid]),
            headers: $this->authenticateAs($this->actor),
        )
            ->assertOk()
            ->assertJson([
                'clickIdType' => 'LinkedIn',
                'clickIdValue' => 'linkedin-id-101',
            ]);
    });

    it('prioritises google click id when multiple are present', function () {
        $application = Application::factory()
            ->owned($this->actor)
            ->create();

        Lead::factory()->create([
            'application_id' => $application->id,
            'gclid' => 'google-id-first',
            'fbclid' => 'fb-id-second',
            'msclkid' => 'ms-id-third',
        ]);

        getJson(
            uri: route('api.v2.applications.attribution', ['application' => $application->guid]),
            headers: $this->authenticateAs($this->actor),
        )
            ->assertOk()
            ->assertJson([
                'clickIdType' => 'Google',
                'clickIdValue' => 'google-id-first',
            ]);
    });
});
