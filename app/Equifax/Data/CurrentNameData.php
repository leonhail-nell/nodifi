<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use Illuminate\Http\Request;
use Spatie\LaravelData\Optional;

class CurrentNameData extends Data
{
    public function __construct(
        public string $familyName,
        public string $firstGivenName,
        public Optional|string|null $otherGivenName,
    ) {
    }

    public static function fromRequest(Request $request): static
    {
        return new static(
            familyName: $request->string('familyName')->toString(),
            firstGivenName: $request->string('firstGivenName')->toString(),
            otherGivenName: $request->optional('otherGivenName', fn ($value) => trim($value)) ?: Optional::create(),
        );
    }
}
