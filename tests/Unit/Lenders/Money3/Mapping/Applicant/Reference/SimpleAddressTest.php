<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Reference\SimpleAddress;
use App\Models\Application\Address;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('returns null when state is outside australia', function (?string $state, bool $expected) {
    expect(is_null(SimpleAddress::fromModel(Address::factory()->create([
        'state' => $state,
    ]))))->toBe($expected);
})->with([
    'Australian Capital Territory' => ['Australian Capital Territory', false],
    'New South Wales' => ['New South Wales', false],
    'Northern Territory' => ['Northern Territory', false],
    'Queensland' => ['Queensland', false],
    'South Australia' => ['South Australia', false],
    'Tasmania' => ['Tasmania', false],
    'Victoria' => ['Victoria', false],
    'Western Australia' => ['Western Australia', false],
    'Outside Australia' => ['Outside Australia', true],
    'Florida' => ['Florida', true],
    'Null' => [null, true],
]);
