<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Kinds\Person as PersonKind;

class AssociateDefaultPerson extends LixiAction
{
    public function execute(): void
    {
        if ($this->getApplication()->people->isNotEmpty()) {
            return;
        }

        if (! empty($this->getPackage()->application()->companyApplicant)) {
            return;
        }

        tap($this->getApplication()->people()->create([
            'kind_id' => PersonKind::individual()->value,
        ]), function (Person $person) {
            $part = $person->parentParts()->make()->forceFill([
                'kind_id' => (string) Part::applicant(),
                'priority' => 1,
            ]);

            $part->application()->associate($this->getApplication());
            $part->parent()->associate($this->getApplication()->loan);
            $part->save();
        });
    }
}
