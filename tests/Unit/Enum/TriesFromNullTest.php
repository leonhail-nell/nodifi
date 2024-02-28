<?php

declare(strict_types=1);

namespace Tests\Unit\Enum;

use App\Enums\Applications\BankruptcyClaimed;
use Spatie\LaravelData\Optional;

it('can create from null and optional', function ($value, $expected) {
    expect(BankruptcyClaimed::tryFromNull($value))->toBe($expected);
})->with([
    ['Never', BankruptcyClaimed::Never],
    [Optional::create(), null],
    [null, null],
]);
