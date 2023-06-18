<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;

use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject;

final class Other extends DataTransferObject
{
    public bool $circumstancesChanging;

    public ?string $changeInformation;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'circumstancesChanging' => $person->lender->financeOne?->otherHasCircumstancesChanging,
            'changeInformation' => $person->lender->financeOne?->otherChangeInformation,
        ]);
    }

    public function toArray(): array
    {
        return collect(array_of_strings(parent::toArray(), except: [
            'circumstancesChanging',
        ]))
            ->unless($this->circumstancesChanging, fn (Collection $fields) => $fields->except('changeInformation'))
            ->toArray();
    }
}
