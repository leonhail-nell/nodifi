<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\Group;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

it('returns a logo for a group', function () {
    $group = Group::factory()->make();
    $group->settings->theme->logoPath = '/some/path/to/logo.png';
    $group->save();

    expect($group->logoPath())->toContain('/some/path/to/logo.png');
});

it('returns a null logo for a group when there is no logo', function () {
    $group = Group::factory()->make();

    expect($group->logoPath())->toBeNull();
});

it('sets the default group slug to the group id', function () {
    $group = Group::create([
        'name' => 'Testing',
    ]);

    expect($group)->slug->toBe($group->id);
});

it('uses the slug when specified', function () {
    // Slug is not fillable, so this would be an explicit execution
    $group = Group::forceCreate([
        'name' => 'Testing',
        'slug' => 'some-testing',
    ]);

    expect($group)->slug->toBe('some-testing');
});
