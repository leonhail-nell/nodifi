<?php

declare(strict_types=1);

namespace App\Data\GlassGuide;

use App\Data\GlassGuide\Concerns\CalculatesAverageKilometers;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use SimpleXMLElement;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AutoDetailsData extends Data
{
    use CalculatesAverageKilometers;

    public function __construct(
        public string $nvic,
        public string $model,
        public string $name,
        public Money $rrp,
        public string $year,
        public Money $tradeLow,
        public Money $trade,
        public Money $retail,
        public string $classCode,
        public string $className,
        public CarbonImmutable $releaseDate,
        public int $averageKilometers = 0,
        public int $averageKilometersFor = 0,
        public int $averageKilometersThen = 0,
        public int $calculatedKilometers = 0,
    ) {
    }

    public static function fromXml(SimpleXMLElement $element): static
    {
        return AutoDetailsData::from([
            'nvic' => (string) $element->NVIC_CUR,
            'model' => (string) $element->NVIC_MODEL,
            'name' => (string) $element->ModelName,
            'rrp' => (string) $element->RRP,
            'year' => (string) $element->YearCreate,
            'tradeLow' => (string) $element->TradeLow,
            'trade' => (string) $element->Trade,
            'retail' => (string) $element->Retail,
            'classCode' => (string) $element->ClassCode,
            'className' => (string) $element->ClassName,
            'releaseDate' => (string) $element->ReleaseDate,
            'averageKilometers' => intval((string) $element->AVERAGEKM),
            'averageKilometersFor' => intval((string) $element->AVERAGEKMFOR),
            'averageKilometersThen' => intval((string) $element->AVERAGEKMTHEN),
        ])->setCalculatedKilometers();
    }

    private function setCalculatedKilometers(): static
    {
        return static::from([
            ...$this->all(),
            'calculatedKilometers' => $this->calculateAverageKilometers(
                $this->year,
                $this->averageKilometers,
                $this->averageKilometersFor,
                $this->averageKilometersThen,
            ),
        ]);
    }
}
