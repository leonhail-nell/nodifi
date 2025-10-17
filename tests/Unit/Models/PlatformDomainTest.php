<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

describe(PlatformDomain::class, function () {
    it('creates a platform domain for a group linked introducer', function () {
        $group = Group::withoutEvents(function () {
            return Group::forceCreate([
                'name' => 'Introducer Life Pty Ltd',
                'slug' => 'introducer-life',
            ]);
        });

        $domain = $group->platformDomains()->create([
            'platform_id' => Platform::IntroducerPortal->id(),
        ]);

        expect($domain)->domain->toBe('introducer-life.introducer.test');
    });

    it('uses the explicit domain when provided', function () {
        $group = Group::withoutEvents(function () {
            return Group::forceCreate([
                'name' => 'Introducer Life Pty Ltd',
                'slug' => 'introducer-life',
            ]);
        });

        $domain = $group->platformDomains()->create([
            'platform_id' => Platform::IntroducerPortal->id(),
            'domain' => 'totally-custom.introducer.test',
        ]);

        expect($domain)->domain->toBe('totally-custom.introducer.test');
    });

    it('does not duplicate an existing domain', function () {
        $group = Group::withoutEvents(function () {
            return Group::forceCreate([
                'name' => 'Introducer Life Pty Ltd',
                'slug' => 'introducer-life',
            ]);
        });

        $group->platformDomains()->create([
            'platform_id' => Platform::IntroducerPortal->id(),
            'domain' => 'introducer-life.introducer.test',
        ]);

        $group->platformDomains()->create([
            'platform_id' => Platform::IntroducerPortal->id(),
        ]);

        expect($group->platformDomains()->count())->toBe(1);
    });
});
