<?php

declare(strict_types=1);

namespace App\Concerns\Xml;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Saloon\XmlWrangler\Data\Element;

trait TriesFromXmlElement
{
    protected function stringOrNull(array $element, string $key): ?string
    {
        if (! isset($element[$key])) {
            return null;
        }

        $value = $element[$key];

        return is_string($value) ? $value : $value->getContent();
    }

    protected function dateOrNull(array $element, string $key): ?CarbonInterface
    {
        $value = $this->stringOrNull($element, $key);

        /** @var CarbonInterface|null $date */
        $date = rescue(
            callback: fn () => $value ? Date::parse($value) : null,
            report: false
        );

        return $date;
    }

    protected function elementOrNull(array $element, string $key): ?Element
    {
        return $element[$key] ?? null;
    }
}
