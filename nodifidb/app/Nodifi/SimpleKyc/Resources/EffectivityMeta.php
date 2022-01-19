<?php

namespace App\Nodifi\SimpleKyc\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use DateTime;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

class EffectivityMeta extends DataTransferObject
{
    use ParsesDates;

    public const DATE_FROM = 'from';

    public const DATE_TO = 'to';

    public const DATE_CURRENT = '(Current)';

    public string $value;

    public CarbonInterface $effectiveFrom;

    public ?CarbonInterface $effectiveTo;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'value' => $this->normaliseValue($parameters),
            'effectiveFrom' => $this->normaliseDate($parameters, self::DATE_FROM),
            'effectiveTo' => $this->normaliseDate($parameters, self::DATE_TO),
        ]);
    }

    protected function normaliseValue(array $parameters): string
    {
        if (Arr::has($parameters, 'value')) {
            return Arr::get($parameters, 'value');
        }

        return Arr::get($parameters, 'name');
    }

    protected function normaliseDate(array $parameters, string $field): ?DateTime
    {
        if ($field === self::DATE_FROM) {
            return $this->parseFrom($parameters);
        }

        if ($field === self::DATE_TO) {
            return $this->parseTo($parameters);
        }

        return null;
    }

    protected function parseFrom(array $parameters): ?DateTime
    {
        if (Arr::has($parameters, 'from')) {
            $value = Arr::get($parameters, 'from');
        } elseif (Arr::has($parameters, 'effectiveFrom')) {
            $value = Arr::get($parameters, 'effectiveFrom');
        }

        return Date::parse($value);
    }

    protected function parseTo(array $parameters): ?DateTime
    {
        if (Arr::has($parameters, 'to')) {
            $value = Arr::get($parameters, 'to');
        } elseif (Arr::has($parameters, 'effectiveTo')) {
            $value = Arr::get($parameters, 'effectiveTo');
        }

        if ($value === self::DATE_CURRENT) {
            return null;
        }

        return Date::parse($value);
    }
}
