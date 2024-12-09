<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\AuDialingCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

/**
 * @property-read string $number
 */
class Phone extends LixiDataTransferObject
{
    public ?AuDialingCode $australianDialingCode;

    public ?string $countryCode;

    public ?string $overseasDialingCode;

    /**
     * The number propery is set private such that we force access to it
     * via the magic __get method allowing us to properly reformat it.
     */
    private ?string $number;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'australianDialingCode' => AuDialingCode::tryFrom(data_get($parameters, 'australianDialingCode')),
        ]));

        $this->number = data_get($parameters, 'number');
    }

    public function toNodifi(): array
    {
        return array_merge(parent::toNodifi(), [
            'number' => $this->__toString(),
        ]);
    }

    public function __get($name)
    {
        if ($name === 'number') {
            return $this->__toString() ?: null;
        }

        return $this->{$name};
    }

    public function __toString(): string
    {
        return preg_replace([
            '/[^\d]/',
            '/^61(\d{1,13})/',
        ], [
            '',
            '0$1',
        ], $this->number ?: '');
    }
}
