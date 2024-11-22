<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Actions;

use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Validation\ValidationException;

class RemovePersonFromLoan
{
    public function __invoke(Person $person): Person
    {
        $application = $person->application;

        throw_unless(
            $person->isApplicant() || $person->isNonBorrower(),
            ValidationException::withMessages(['person' => "Person `{$person->id}` is not an applicant or non-borrowing spouse."])
        );

        throw_unless(
            filled($application) && $application->isConsumer(),
            ValidationException::withMessages(['person' => "Person `{$person->id}` is not related to a consumer application."])
        );

        throw_if(
            $person->isApplicant() && $application->applicants()->count() === 1,
            ValidationException::withMessages(['application' => 'Cannot remove person as they are the only applicant on this application.'])
        );

        if ($person->isNonBorrower()) {
            $person->parentParts()->delete();

            return $person;
        }

        $partTree = PartTree::make($application);

        $secondaryApplicant = $partTree
            ->applicants(Person::class)
            ->filter(fn (Person $person) => $person->isNonPrimaryApplicant())
            ->first();

        $partTree
            ->parts()
            ->where('kind_id', Kinds\Part::applicant())
            ->each(fn (Part $part) => $part->delete());

        AddApplicationPart::make($application->refresh())
            ->add($secondaryApplicant)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return $person->refresh();
    }
}
