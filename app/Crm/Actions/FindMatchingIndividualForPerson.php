<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Crm\Data\PersonMatchOutcome;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Collection;

final readonly class FindMatchingIndividualForPerson
{
    /**
     * @param  Collection<int, Individual>  $individuals  All Individuals owned by the group, including any created during this run.
     */
    public function __invoke(Person $person, Collection $individuals): PersonMatchOutcome
    {
        $firstName = mb_strtolower((string) ($person->first_name ?? ''));
        $lastName = mb_strtolower((string) ($person->last_name ?? ''));

        // Phase 1 — name gate (required)
        $candidates = $individuals->filter(
            fn (Individual $individual) => mb_strtolower($individual->first_name) === $firstName
                && mb_strtolower((string) ($individual->last_name ?? '')) === $lastName
        );

        if ($candidates->isEmpty()) {
            return PersonMatchOutcome::unmatched();
        }

        // Phase 2 — score and disqualify
        $scored = $candidates
            ->map(fn (Individual $individual) => [
                'individual' => $individual,
                'score' => $this->score($person, $individual),
            ])
            ->filter(fn (array $item) => $item['score'] !== null); // null = disqualified

        if ($scored->isEmpty()) {
            return PersonMatchOutcome::unmatched();
        }

        // Phase 3 — select
        $maxScore = $scored->max('score');
        $topCandidates = $scored->where('score', $maxScore);

        if ($topCandidates->hasSole()) {
            return PersonMatchOutcome::matched($topCandidates->first()['individual']);
        }

        return PersonMatchOutcome::ambiguous($topCandidates->pluck('individual'));
    }

    /**
     * Score a Person–Individual pair. Returns null if the pair is disqualified.
     */
    private function score(Person $person, Individual $individual): ?int
    {
        $score = 0;

        // Email: both present → match = +2, conflict = disqualify
        $personEmail = filled($person->email) ? mb_strtolower((string) $person->email) : null;
        $individualEmail = filled($individual->email) ? mb_strtolower((string) $individual->email) : null;

        if ($personEmail !== null && $individualEmail !== null) {
            if ($personEmail !== $individualEmail) {
                return null; // conflicting email — disqualify
            }

            $score += 2;
        }

        // Phone: both present → match = +2, conflict = disqualify
        $personPhones = array_values(array_filter([
            filled($person->mobile_phone) ? AustralianPhoneNumber::make((string) $person->mobile_phone)->value() : null,
            filled($person->other_phone) ? AustralianPhoneNumber::make((string) $person->other_phone)->value() : null,
        ]));

        $individualPhone = $individual->phone?->value();

        if (! empty($personPhones) && $individualPhone !== null) {
            if (! in_array($individualPhone, $personPhones, true)) {
                return null; // conflicting phone — disqualify
            }

            $score += 2;
        }

        return $score;
    }
}
