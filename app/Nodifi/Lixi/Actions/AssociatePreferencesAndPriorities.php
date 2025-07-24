<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Enums\ConsumerAsset\CustomerPriority;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\Preferences;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AssociatePreferencesAndPriorities extends LixiAction
{
    public function execute(): void
    {
        if (is_null($preferences = $this->getPackage()->package->content->needsAnalysis?->preferences)) {
            return;
        }

        match (true) {
            $this->getApplication()->owner?->userSetting?->bid === 1 => $this->associateBid($preferences),
            default => $this->associateCpdd($preferences),
        };
    }

    private function associateBid(Preferences $preferences): void
    {
        $this->getApplication()->bid()->create([
            'guid' => Str::uuid7()->toString(),
            'client_lender_preference' => $preferences->preferredLendersDetails ?: 'Not stated',
            'customer_priorities' => $this->mapPriorities($preferences->prioritiesAndReasons),
        ]);
    }

    private function associateCpdd(Preferences $preferences): void
    {
        $this->getApplication()->creditProposalDisclosure()->create([
            'client_settlement' => $this->mapSettlement($preferences->summary),
            'client_lender_preference' => $preferences->preferredLendersDetails ?: 'Not stated',
            'customer_priorities' => $this->mapPriorities($preferences->prioritiesAndReasons),
        ]);
    }

    private function mapPriorities(?string $priorities): array
    {
        return collect(explode(' ', $priorities ?: ''))
            ->map(fn (string $priority) => CustomerPriority::fromLixi($priority))
            ->filter()
            ->all();
    }

    private function mapSettlement(?string $summary): ?string
    {
        if (blank($settlement = $this->summary($summary)->get('turnAroundTimeInDays'))) {
            return null;
        }

        return ($settlement == 1) ? 'ASAP' : sprintf('%d %s', $settlement, Str::plural('day', $settlement));
    }

    private function summary(?string $summary): Collection
    {
        return once(fn (): Collection => collect(explode("\n", $summary ?: ''))
            ->filter()
            ->mapWithKeys(function ($pair) {
                [$key, $value] = array_map('trim', explode(':', $pair));

                return [$key => $value];
            })
        );
    }
}
