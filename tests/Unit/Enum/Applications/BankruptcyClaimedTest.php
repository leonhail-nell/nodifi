<?php

declare(strict_types=1);

namespace Tests\Unit\Enum\Applications;

use App\Enums\Applications\BankruptcyClaimed;
use Tests\TestCase;

uses(TestCase::class);

it('checks if bankrupt', function ($enum, $expected) {
    expect($enum->hasBankruptcy())->toBe($expected);
})->with([
    [BankruptcyClaimed::Never, false],
    [BankruptcyClaimed::Current, true],
    [BankruptcyClaimed::Discharged, true],
]);
