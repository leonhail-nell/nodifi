<?php

declare(strict_types=1);

use App\Models\Application\DocumentationAccessKey;
use App\Models\Application\Group;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('HiddenDocs');

describe(DocumentationAccessKey::class, function () {
    it('auto-generates a 22-char ULID base58 key on creation', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
        ]);

        expect($accessKey->key)
            ->toBeString()
            ->toHaveLength(22);
    });

    it('allows manually setting a key', function () {
        $group = Group::factory()->create();
        $customKey = 'ABC123XYZ789CUSTOM123';

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'key' => $customKey,
            'allowed_groups' => ['Beta'],
            'active' => true,
        ]);

        expect($accessKey->key)->toBe($customKey);
    });

    it('validates key is valid when active and not expired', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
            'expires_at' => now()->addDays(30),
        ]);

        expect($accessKey->isValid())->toBeTrue();
    });

    it('validates key is invalid when inactive', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => false,
            'expires_at' => now()->addDays(30),
        ]);

        expect($accessKey->isValid())->toBeFalse();
    });

    it('validates key is invalid when expired', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
            'expires_at' => now()->subDays(1),
        ]);

        expect($accessKey->isValid())->toBeFalse();
    });

    it('validates key is valid when expires_at is null (evergreen)', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
            'expires_at' => null,
        ]);

        expect($accessKey->isValid())->toBeTrue();
    });

    it('grants access to allowed groups', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta', 'Experimental'],
            'active' => true,
        ]);

        expect($accessKey->canAccessGroup('Beta'))->toBeTrue();
        expect($accessKey->canAccessGroup('Experimental'))->toBeTrue();
    });

    it('denies access to non-allowed groups', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => true,
        ]);

        expect($accessKey->canAccessGroup('Experimental'))->toBeFalse();
        expect($accessKey->canAccessGroup('Alpha'))->toBeFalse();
    });

    it('denies all access when allowed_groups is empty', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => [],
            'active' => true,
        ]);

        expect($accessKey->canAccessGroup('Beta'))->toBeFalse();
        expect($accessKey->canAccessGroup('Experimental'))->toBeFalse();
    });

    it('denies access when key is invalid', function () {
        $group = Group::factory()->create();

        $accessKey = DocumentationAccessKey::create([
            'group_id' => $group->id,
            'name' => 'Test Key',
            'allowed_groups' => ['Beta'],
            'active' => false,
        ]);

        expect($accessKey->canAccessGroup('Beta'))->toBeFalse();
    });
});
