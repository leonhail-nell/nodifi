<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Actions;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\PartTree\PartTree;
use RuntimeException;

class ReattachPersonToLoan
{
    public function __invoke(Person $person, ?Part $newRole = null): Person
    {
        if (filled($newRole) && $person->parentParts->pluck('kind_id')->contains($newRole->value)) {
            return $person;
        }

        throw_unless(
            filled($person->application?->loan),
            new RuntimeException("Person `{$person->id}` is not related to an application or loan.")
        );

        throw_unless(
            is_null($newRole) || in_array($newRole, [
                Part::applicant(),
                Part::nonBorrowingSpouse(),
            ]),
            new RuntimeException("Cannot attach person `{$person->id}` as a person can only be attached to a loan as an applicant or non-borrowing spouse.")
        );

        throw_if(
            $person->application->loan->childParts->filter->isPeople()->count() > 1
            && PartTree::make($person->application)->doesntHave($person),
            new RuntimeException("Cannot attach person `{$person->id}` as an application loan can only have attached people.")
        );

        $person
            ->application
            ->loan
            ->childParts()
            ->where('child_partable_id', $person->id)
            ->delete();

        if (is_null($newRole)) {
            $person->expenses()->detach();
        }

        if (filled($newRole)) {
            AddApplicationPart::make($person->application)
                ->add($person)
                ->toLoan()
                ->as(Part::from($newRole))
                ->save();
        }

        if ($newRole?->isNonBorrowingSpouse()) {
            PartTree::make($person->application->refresh())
                ->parts()->where('kind_id', Part::applicant())->first()?->update([
                    'priority' => 1,
                ]);
        }

        return $person->refresh();
    }
}
