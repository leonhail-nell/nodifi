<?php

declare(strict_types=1);

use App\Documents\Concerns\RendersImages;
use App\Models\Application\Application;
use App\Models\Application\Group;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, RendersImages::class);

it('retrieves the URL of the logo', function () {
    Storage::fake();

    $group = Group::factory()->withThemeLogo('some/path')->create();

    $application = Application::factory()->create([
        'group_id' => $group->id,
    ]);

    expect($this->applicationLogoUrl($application))->toBe('/storage/some/path');
    expect($this->groupLogoUrl($group))->toBe('/storage/some/path');
});

it('returns an empty string if the logo cannot be found', function () {
    expect($this->groupLogoUrl(Group::factory()->create()))->toBe('');
    expect($this->groupLogoUrl(null))->toBe('');
    expect($this->applicationLogoUrl(Application::factory()->create()))->toBe('');
    expect($this->applicationLogoUrl(null))->toBe('');
});

it('returns the logo for use in an introducer portal', function () {
    Storage::fake();

    $group = Group::factory()
        ->withIntroducerPortalLogo('correct/path')
        ->withThemeLogo('some/path')
        ->create();

    expect($this->groupDocumentLogoUrl($group))->toBe('/storage/correct/path');
});

it('defaults the introducer portal logo to the mycrm logo', function () {
    Storage::fake();

    $group = Group::factory()
        ->withThemeLogo('some/path')
        ->create();

    expect($this->groupDocumentLogoUrl($group))->toBe('/storage/some/path');
});

it('uses dark logo for documents when available', function () {
    Storage::fake();

    $group = Group::factory()
        ->withLargeDarkLogo('dark/path')
        ->withThemeLogo('some/path')
        ->create();

    expect($this->groupDocumentLogoUrl($group))->toBe('/storage/dark/path');
});

it('falls back to regular logo for documents when dark logo missing', function () {
    Storage::fake();

    $group = Group::factory()
        ->withThemeLogo('some/path')
        ->create();

    expect($this->groupDocumentLogoUrl($group))->toBe('/storage/some/path');
});

it('returns empty string for document logo when no logos available', function () {
    Storage::fake();

    $group = Group::factory()->create();

    expect($this->groupDocumentLogoUrl($group))->toBe('');
});
