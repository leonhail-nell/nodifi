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
