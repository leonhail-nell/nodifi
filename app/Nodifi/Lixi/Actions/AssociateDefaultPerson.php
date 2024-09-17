<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class AssociateDefaultPerson extends LixiAction
{
    public function execute(): void
    {
        if ($this->getApplication()->people->isNotEmpty()) {
            return;
        }

        // Don't add a default person if there are either company or trust applicants
        if (! empty($this->getPackage()->application()->companyApplicant) ||
            ! empty($this->getPackage()->application()->trustApplicant)
        ) {
            return;
        }

        tap($this->getApplication()->people()->create([
            'kind_id' => PersonKind::individual()->value,
        ]), function (Person $person) {
            AddApplicationPart::make($this->getApplication())
                ->add($person)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();
        });
    }
}
