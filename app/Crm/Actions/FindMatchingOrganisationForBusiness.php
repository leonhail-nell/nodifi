<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Crm\Data\BusinessMatchOutcome;
use App\Models\Application\Business;
use App\Models\Crm\Organisation;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final readonly class FindMatchingOrganisationForBusiness
{
    /**
     * @param  Collection<int, Organisation>  $organisations  All Organisations owned by the group, including any created during this run.
     */
    public function __invoke(Business $business, Collection $organisations): BusinessMatchOutcome
    {
        $abn = $this->normaliseIdentifier((string) ($business->abn_number ?? ''));
        $acn = $this->normaliseIdentifier((string) ($business->acn_number ?? ''));
        $legalName = filled($business->business_legal_name)
            ? Str::of((string) $business->business_legal_name)->lower()->squish()->value()
            : null;
        $businessName = filled($business->registered_business_name)
            ? Str::of((string) $business->registered_business_name)->lower()->squish()->value()
            : null;

        // No identifiers at all — skip matching, flag for creation
        if (! $abn && ! $acn && ! $legalName && ! $businessName) {
            return BusinessMatchOutcome::unmatched();
        }

        $scored = $organisations
            ->map(fn (Organisation $org) => [
                'organisation' => $org,
                'score' => $this->score($org, $abn, $acn, $legalName, $businessName),
            ])
            ->filter(fn (array $item) => $item['score'] !== null && $item['score'] > 0);

        if ($scored->isEmpty()) {
            return BusinessMatchOutcome::unmatched();
        }

        $maxScore = $scored->max('score');
        $topCandidates = $scored->where('score', $maxScore);

        if ($topCandidates->hasSole()) {
            return BusinessMatchOutcome::matched($topCandidates->first()['organisation']);
        }

        return BusinessMatchOutcome::ambiguous($topCandidates->pluck('organisation'));
    }

    /**
     * Score a Business–Organisation pair. Returns null if disqualified, int score otherwise.
     */
    private function score(
        Organisation $org,
        ?string $abn,
        ?string $acn,
        ?string $legalName,
        ?string $businessName,
    ): ?int {
        $score = 0;

        $orgAbn = $this->normaliseIdentifier((string) ($org->abn ?? ''));
        $orgAcn = $this->normaliseIdentifier((string) ($org->acn ?? ''));

        // ABN: both present → match = +3, conflict = disqualify
        if ($abn && $orgAbn) {
            if ($abn !== $orgAbn) {
                return null; // conflicting ABN — disqualify
            }

            $score += 3;
        }

        // ACN: both present → match = +3, conflict = disqualify
        if ($acn && $orgAcn) {
            if ($acn !== $orgAcn) {
                return null; // conflicting ACN — disqualify
            }

            $score += 3;
        }

        // Legal name: case-insensitive match = +2
        if ($legalName && filled($org->legal_name)) {
            if ($legalName === Str::of((string) $org->legal_name)->lower()->squish()->value()) {
                $score += 2;
            }
        }

        // Business name: case-insensitive match = +1
        if ($businessName && filled($org->business_name)) {
            if ($businessName === Str::of((string) $org->business_name)->lower()->squish()->value()) {
                $score += 1;
            }
        }

        return $score;
    }

    private function normaliseIdentifier(string $value): ?string
    {
        $stripped = preg_replace('/\D/', '', $value) ?? '';

        return filled($stripped) ? $stripped : null;
    }
}
