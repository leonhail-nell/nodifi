<?php

declare(strict_types=1);

use App\Enums\YesNo;
use App\Models\Application\Reference;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('resolves display name for business reference with business name', function () {
    $reference = Reference::factory()->make([
        'is_business' => YesNo::Yes->value,
        'business_name' => 'ABC Company Ltd',
        'name' => 'John Doe',
    ]);

    expect($reference->display_name)->toBe('ABC Company Ltd');
});

it('resolves display name for business reference with empty business name uses name if filled', function () {
    $reference = Reference::factory()->make([
        'id' => '12345',
        'is_business' => YesNo::Yes->value,
        'business_name' => '',
        'name' => 'John Doe',
    ]);

    expect($reference->display_name)->toBe('Reference 12345');
});

it('resolves display name for business reference with null business name uses name if filled', function () {
    $reference = Reference::factory()->make([
        'id' => '12345',
        'is_business' => YesNo::Yes->value,
        'business_name' => null,
        'name' => 'John Doe',
    ]);

    expect($reference->display_name)->toBe('Reference 12345');
});

it('resolves display name for individual reference with name', function () {
    $reference = Reference::factory()->make([
        'is_business' => YesNo::No->value,
        'business_name' => 'ABC Company Ltd',
        'name' => 'Jane Smith',
    ]);

    expect($reference->display_name)->toBe('Jane Smith');
});

it('resolves display name for reference with null is_business uses name if filled', function () {
    $reference = Reference::factory()->make([
        'is_business' => null,
        'business_name' => 'ABC Company Ltd',
        'name' => 'Jane Smith',
    ]);

    expect($reference->display_name)->toBe('Jane Smith');
});

it('resolves display name with fallback to reference id when no name', function () {
    $reference = Reference::factory()->make([
        'id' => '67890',
        'is_business' => YesNo::No->value,
        'business_name' => null,
        'name' => null,
    ]);

    expect($reference->display_name)->toBe('Reference 67890');
});

it('resolves display name with fallback to reference id when name is empty', function () {
    $reference = Reference::factory()->make([
        'id' => '67890',
        'is_business' => YesNo::No->value,
        'business_name' => 'Some Business',
        'name' => '   ',
    ]);

    expect($reference->display_name)->toBe('Reference 67890');
});

it('resolves display name and trims whitespace from business name', function () {
    $reference = Reference::factory()->make([
        'is_business' => YesNo::Yes->value,
        'business_name' => '   Whitespace Company   ',
        'name' => 'John Doe',
    ]);

    expect($reference->display_name)->toBe('Whitespace Company');
});
