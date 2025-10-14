<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Actions\Concerns\MocksAction;
use App\Enums\TermSlug;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Commitment;
use App\Models\Application\Person;
use App\Models\Application\Term;
use App\User;

class CommitToTerm
{
    use MocksAction;

    public function __invoke(
        Application $application,
        User $committer,
        Person|Business|User $committed,
        TermSlug $termSlug,
        bool $isTermAccepted = true,
    ): ?Commitment {
        $term = Term::query()
            ->forSlug($termSlug)
            ->first();

        throw_if(
            condition: is_null($term),
            exception: vsprintf('Terms of use have not been seeded for the term slug `%s` in this environment.', [
                $termSlug->value,
            ]),
        );

        throw_unless(
            condition: $this->isAttached($application, $committed),
            exception: vsprintf('Committed entity `%s` `%s` is not attached to application `%s`.', [
                class_basename($committed),
                $committed->id,
                $application->id,
            ]),
        );

        if ($isTermAccepted) {
            return $this->acceptTerm(
                application: $application,
                committer: $committer,
                committed: $committed,
                term: $term,
            );
        }

        return $this->rejectTerm(
            committed: $committed,
            termSlug: $termSlug,
        );
    }

    private function acceptTerm(
        Application $application,
        User $committer,
        Person|Business|User $committed,
        term $term,
    ) {
        $commitment = Commitment::create([
            'committer_user_id' => $committer->id,
            'application_id' => $application->id,
        ]);

        $commitment
            ->terms()
            ->attach($term);

        if ($committed instanceof User) {
            $committed
                ->committedCommitments()
                ->save($commitment);
        } else {
            $committed
                ->commitments()
                ->save($commitment);
        }

        return $commitment;
    }

    private function rejectTerm(
        Person|Business|User $committed,
        TermSlug $termSlug,
    ) {
        if ($committed instanceof User) {
            $committed
                ->committedCommitments
                ->filter->hasTerm($termSlug)
                ->each->delete();
        } else {
            $committed
                ->commitments
                ->filter->hasTerm($termSlug)
                ->each->delete();
        }

        return null;
    }

    private function isAttached(
        Application $application,
        Person|Business|User $committed,
    ): bool {
        if ($committed instanceof User) {
            return $application->users->contains($committed) || $application->owner?->is($committed);
        }

        return $committed->application_id === $application->id;
    }
}
