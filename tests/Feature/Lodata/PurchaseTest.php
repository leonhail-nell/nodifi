<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Models\Application\Purchase;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('shows the correct identifier', function (array $attributes, string $expectedIdentifier) {
    $this->actingAs($this->resolveActor('admin'));

    $purchase = Purchase::factory()->create($attributes);

    getJson("/odata/Purchases({$purchase->id})")
        ->tap(function (TestResponse $r) use ($expectedIdentifier) {
            expect(json_decode($r->streamedContent()))
                ->identifier->toBe($expectedIdentifier);
        });
})->with([
    'purchase with vin' => [['vin' => 'ABC123', 'hin' => null, 'serial_number' => null], 'ABC123'],
    'purchase with hin' => [['hin' => 'DEF456', 'vin' => null, 'serial_number' => null], 'DEF456'],
    'purchase with serial' => [['serial_number' => 'HIJ789', 'vin' => null, 'hin' => null], 'HIJ789'],
]);
