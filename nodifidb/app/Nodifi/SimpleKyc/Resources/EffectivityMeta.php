<?php

namespace App\Nodifi\SimpleKyc\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EffectivityMeta extends FlexibleDataTransferObject
{
    use ParsesDates;

    public const DATE_FROM = 'from';

    public const DATE_TO = 'to';

    public const DATE_CURRENT = '(Current)';

    public const DATE_ACTIVE_TO = '0001-01-01';

    public ?string $value;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'value' => $this->normaliseValue($parameters),
            'effectiveFrom' => $this->normaliseDate($parameters, self::DATE_FROM),
            'effectiveTo' => $this->normaliseDate($parameters, self::DATE_TO),
        ]);
    }

    protected function normaliseValue(array $parameters): ?string
    {
        if (Arr::has($parameters, 'value')) {
            return Arr::get($parameters, 'value');
        }

        if (Arr::has($parameters, 'entityStatusCode')) {
            return Arr::get($parameters, 'entityStatusCode');
        }

        if (Arr::has($parameters, 'organisationName')) {
            return Arr::get($parameters, 'organisationName');
        }

        if (Arr::has($parameters, 'status')) {
            return Arr::get($parameters, 'status');
        }

        return Arr::get($parameters, 'name');
    }

    protected function normaliseDate(array $parameters, string $field): ?CarbonInterface
    {
        if ($field === self::DATE_FROM) {
            return $this->parseFrom($parameters);
        }

        if ($field === self::DATE_TO) {
            return $this->parseTo($parameters);
        }

        return null;
    }

    protected function parseFrom(array $parameters): ?CarbonInterface
    {
        return $this->parseDate(match (true) {
            isset($parameters['from']) => $parameters['from'],
            isset($parameters['effectiveFrom']) => $parameters['effectiveFrom'],
            isset($parameters['startDate']) => $parameters['startDate'],
            default => null,
        });
    }

    protected function parseTo(array $parameters): ?CarbonInterface
    {
        $value = match (true) {
            isset($parameters['to']) => $parameters['to'],
            isset($parameters['effectiveTo']) => $parameters['effectiveTo'],
            isset($parameters['endDate']) => $parameters['endDate'],
            default => null,
        };

        if (in_array($value, [self::DATE_CURRENT, self::DATE_ACTIVE_TO])) {
            return null;
        }

        return $this->parseDate($value);
    }
}
