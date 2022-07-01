<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\NameTitle;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Illuminate\Support\Collection;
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
        return collect(optional($this->nameTitle)->toNodifi())
            ->unless(
                is_null($this->knownAs),
                fn (Collection $c) => $c->push($this->knownAs),
                fn (Collection $c) => $c->push($this->firstName)
            )
            ->merge([$this->middleNames, $this->surname])
            ->filter()
            ->implode(' ');
    }

    public function __toString(): string
    {
        return trim($this->name());
    }
}
