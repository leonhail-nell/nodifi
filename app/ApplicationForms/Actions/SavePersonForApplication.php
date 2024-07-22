<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;

class SavePersonForApplication
{
    public function __invoke(
        Application $application,
        UpdatePersonData $personData,
        ?Person $person = null,
    ): Person {
        $person = is_null($person)
            ? Person::create($personData->toArray())
            : tap($person)->update($personData->toArray());

        $person
            ->kind()->associate(Kinds\Person::individual()->value)
            ->application()->associate($application);

        return tap($person)->save();
    }
}
