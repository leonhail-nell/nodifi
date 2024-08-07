<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\NameTitle;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Stringable;

class PersonName extends LixiDataTransferObject implements Stringable
{
    public ?string $firstName;

    public ?string $knownAs;

    public ?string $middleNames;

    public ?NameTitle $nameTitle;

    public ?string $otherNameTitle;

    public ?string $surname;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'nameTitle' => NameTitle::tryFrom(data_get($parameters, 'nameTitle')),
        ]));
    }

    public function name(): ?string
    {
        return collect([
            $this->nameTitle?->toNodifi(),
            $this->firstName,
            $this->middleNames,
            $this->surname,
        ])
            ->map(fn ($value) => trim($value ?: ''))
            ->filter()
            ->implode(' ');
    }

    public function __toString(): string
    {
        return trim($this->name());
    }
}
