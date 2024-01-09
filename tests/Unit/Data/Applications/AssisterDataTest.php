<?php

declare(strict_types=1);

use App\Data\Applications\AssisterData;
use App\Models\Application\Assister;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates the data object', function (): void {
    $this->assertInstanceOf(
        AssisterData::class,
        AssisterData::from(Assister::first())
    );
});
