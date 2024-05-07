<?php

declare(strict_types=1);

namespace App\Google\Data;

use App\Data\Data;
use App\Enums\AddressSuffix;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Place extends Data
{
    public function __construct(
        public string $id,
        public string $formattedAddress,
        #[DataCollectionOf(AddressComponent::class)]
        public DataCollection $addressComponents,
    ) {
    }

    public function component(string $type): ?AddressComponent
    {
        return $this->addressComponents->first(
            fn (AddressComponent $component) => $component->hasType($type)
        );
    }

    public function streetNumber(): ?string
    {
        if ($this->component('subpremise')?->longText) {
            return ucwords(mb_strtolower(sprintf(
                '%s/%s',
                $this->component('subpremise')?->longText,
                $this->component('street_number')?->longText
            )));
        }

        return $this->component('street_number')?->longText;
    }

    public function streetName(): ?string
    {
        $route = Str::of($this->component('route')?->longText ?: '');

        if ($route->isEmpty()) {
            return null;
        }

        return $route->remove($this->streetType())->squish()->toString();
    }

    public function streetType(): ?string
    {
        $route = Str::of($this->component('route')?->longText ?: '');

        if ($route->isEmpty()) {
            return null;
        }

        if (($suffixCount = $this->suffixCount($route)) > 0) {
            return $route
                ->explode(' ')
                ->pop(++$suffixCount)
                ->reverse()
                ->implode(' ');
        }

        return $route->explode(' ')->last();
    }

    public function suburb(): ?string
    {
        if (! $this->component('sublocality_level_1')?->longText) {
            return $this->component('locality')?->longText;
        }

        if ($this->component('locality')?->longText === $this->component('administrative_area_level_1')?->longText) {
            return $this->component('sublocality_level_1')?->longText;
        }

        return sprintf(
            '%s, %s',
            $this->component('sublocality_level_1')?->longText,
            $this->component('locality')?->longText
        );
    }

    private function suffixCount(Stringable $route): int
    {
        return $route
            ->explode(' ')
            ->reverse()
            ->takeUntil(fn (string $suffix) => ! AddressSuffix::tryFrom($suffix))
            ->count();
    }
}
