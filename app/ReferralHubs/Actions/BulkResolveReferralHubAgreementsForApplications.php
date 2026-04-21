<?php

declare(strict_types=1);

namespace App\ReferralHubs\Actions;

use App\Models\Application\Application;
use App\Models\Application\ReferralHubAgreement;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Bulk-resolve the referral hub agreement that was active at each
 * application's creation time, eager-loading `fees`.
 *
 * The entire point of this is to allow us to calculate the partner split
 * for a large set of applications without round trips to the database to
 * locate the associate referral hub agreement.
 *
 * Does so by querying all the agreements for a respective hub and group pair,
 * then for each application finding which one applied at the time the application
 * was created.
 *
 * It's important that you eager load `referredBy.defaultGroup` in advance for
 * the applications passed in.
 *
 * This action returns a Collection of the associate referral hub agreements keyed by
 * the application ID it applies to. For example:
 *
 * ```
 * [
 *  '135154978455171072' => <associated referral hub agreement>,
 * ]
 * ```
 *
 * Assuming you still have the original list of applications in the calling code you can then
 * access the referral hub agreement by indexing by app ID, e.g.
 *
 * ```
 * $agreements->get($app->id)
 * ```
 */
final readonly class BulkResolveReferralHubAgreementsForApplications
{
    /**
     * @param  Collection<int, Application>  $applications
     * @return Collection<string, ReferralHubAgreement|null>
     */
    public function __invoke(Collection $applications): Collection
    {
        $agreements = $this->loadAllAgreements($applications)
            ->groupBy(fn (ReferralHubAgreement $agreement) => $this->key(
                $agreement->referral_hub_id,
                $agreement->group_id,
            ));

        return $applications->mapWithKeys(fn (Application $application) => [
            $application->id => $this->matchAgreement($application, $agreements),
        ]);
    }

    /**
     * @param  Collection<int, Application>  $applications
     * @return Eloquent\Collection<int, ReferralHubAgreement>
     */
    private function loadAllAgreements(Collection $applications): Eloquent\Collection
    {
        $hubAndGroupPairs = $applications
            ->reject(fn (Application $app) => is_null($app->referred_to_id) || is_null($app->referredBy?->default_group_id))
            ->map(fn (Application $application) => $this->hubAndGroupFor($application))
            ->filter()
            ->unique(fn (array $pair) => $this->key($pair['hub_id'], $pair['group_id']))
            ->values();

        if ($hubAndGroupPairs->isEmpty()) {
            return new Eloquent\Collection();
        }

        return ReferralHubAgreement::query()
            ->with('fees')
            ->where(function (Eloquent\Builder $query) use ($hubAndGroupPairs): void {
                $hubAndGroupPairs->each(fn (array $pair) => $query
                    ->orWhere(fn (Eloquent\Builder $subquery) => $subquery
                        ->where('referral_hub_id', $pair['hub_id'])
                        ->where('group_id', $pair['group_id'])));
            })
            ->get();
    }

    /**
     * @param  Collection<string, Eloquent\Collection<int, ReferralHubAgreement>>  $agreements
     */
    private function matchAgreement(Application $application, Collection $agreements): ?ReferralHubAgreement
    {
        $pair = $this->hubAndGroupFor($application);

        if (is_null($application->created_at)) {
            return null;
        }

        return $agreements
            ->get($this->key($pair['hub_id'], $pair['group_id']))
            ?->first(fn (ReferralHubAgreement $agreement) => $this->isActiveWhen($agreement, $application->created_at));
    }

    /**
     * @return array{hub_id: string, group_id: string}
     */
    private function hubAndGroupFor(Application $application): array
    {
        throw_if(
            is_null($application->referred_to_id) || is_null($application->referredBy?->default_group_id),
            new RuntimeException('Unable to locate agreements for applications without a `referred_to_id` and `referred_by_id`')
        );

        return [
            'hub_id' => $application->referred_to_id,
            'group_id' => $application->referredBy->default_group_id,
        ];
    }

    private function key(string $hubId, string $groupId): string
    {
        return "{$hubId}:{$groupId}";
    }

    private function isActiveWhen(ReferralHubAgreement $agreement, CarbonInterface $when): bool
    {
        return filled($agreement->executed_at)
            && $agreement->executed_at->lessThanOrEqualTo($when)
            && (is_null($agreement->terminated_at) || $agreement->terminated_at->greaterThanOrEqualTo($when));
    }
}
