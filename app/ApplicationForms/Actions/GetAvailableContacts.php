<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final readonly class GetAvailableContacts
{
    private const int LIMIT = 100;

    /**
     * @return \Illuminate\Support\Collection<array-key, \stdClass>|\Illuminate\Support\Collection<array-key, Person>
     */
    public function __invoke(
        Application $application,
        Group $brokerGroup,
        bool $isNodifiUser = false,
        bool $excludeRootIndividuals = false,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $phone = null,
        ?string $email = null,
        ?Part $parentPart = null,
        ?string $partKindId = null,
    ): Collection {
        // By default, only return people already on the application.
        // CRM individuals are included only when a search filter is applied.
        $anyFiltersSet = filled($firstName) || filled($lastName) || filled($phone) || filled($email);

        return match (true) {
            $isNodifiUser && $brokerGroup->can_access_new_crm && $anyFiltersSet => $this->getNewCrmContacts($application, $brokerGroup, $excludeRootIndividuals, $firstName, $lastName, $phone, $email, $parentPart, $partKindId),
            default => $this->applyFilters(
                Person::query()
                    ->where('application_id', $application->id)
                    ->when(
                        $excludeRootIndividuals,
                        fn (Builder $q) => $q->whereNotIn(
                            'id',
                            $application->loanOrFail()
                                ->childParts()
                                ->where('child_partable_type', Person::make()->getMorphClass())
                                ->select('child_partable_id')
                        )
                    )
                    ->when(
                        filled($parentPart) && filled($partKindId),
                        fn (Builder $q) => $q->whereDoesntHave('parentParts', fn (Builder $q) => $q
                            ->where('parent_partable_id', $parentPart?->child_partable_id)
                            ->where('parent_partable_type', $parentPart?->child_partable_type)
                            ->where('kind_id', $partKindId)
                        ),
                    ),
                'mobile_phone',
                $firstName,
                $lastName,
                $phone,
                $email,
            )
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->limit(self::LIMIT)
                ->get(),
        };
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \stdClass>
     */
    private function getNewCrmContacts(
        Application $application,
        Group $brokerGroup,
        bool $excludeRootIndividuals,
        ?string $firstName,
        ?string $lastName,
        ?string $phone,
        ?string $email,
        ?Part $parentPart,
        ?string $partKindId,
    ): Collection {
        // Exclude people already attached as root-level individuals (e.g. SPV directors),
        // so they aren't offered again when building the entity structure.
        $rootPersonIds = $excludeRootIndividuals
            ? $application->loanOrFail()
                ->childParts()
                ->where('child_partable_type', Person::make()->getMorphClass())
                ->select('child_partable_id')
            : null;

        $excludedIndividuals = Person::query()
            ->where('application_id', $application->id)
            ->whereNotNull('individual_id')
            ->where(fn (Builder $q) => $q
                ->whereHas('parentParts', function (Builder $q) use ($parentPart, $partKindId) {
                    $q->when(
                        filled($parentPart) && filled($partKindId),
                        callback: fn ($query) => $query->where('parent_partable_id', $parentPart?->child_partable_id)
                            ->where('parent_partable_type', $parentPart?->child_partable_type)
                            ->where('kind_id', $partKindId)
                    );
                })
                ->orWhereDoesntHave('parentParts')
            )
            ->select('individual_id');

        $individualsQuery = $this->applyFilters(
            Individual::query()
                ->where('owning_broker_group_id', $brokerGroup->id)
                ->notArchived()
                ->whereNotIn('id', $excludedIndividuals)
                ->when(
                    filled($rootPersonIds),
                    fn (Builder $q) => $q->whereNotIn(
                        'id',
                        Person::query()
                            ->whereIn('id', $rootPersonIds)
                            ->whereNotNull('individual_id')
                            ->select('individual_id')
                    )
                )
                ->select([
                    'id',
                    DB::raw("'".ApplicableEntityType::Individual->value."' as contact_type"),
                    'first_name',
                    'last_name',
                    'middle_name',
                    'email',
                    'phone',
                    'id as crm_id',
                ]),
            'phone',
            $firstName,
            $lastName,
            $phone,
            $email,
        )->toBase();

        $peopleQuery = $this->applyFilters(
            Person::query()
                ->select([
                    'id',
                    DB::raw("'".ApplicableEntityType::Person->value."' as contact_type"),
                    'first_name',
                    'last_name',
                    'middle_name',
                    'email',
                    'mobile_phone as phone',
                    'individual_id as crm_id',
                ])
                ->where('application_id', $application->id)
                ->when(
                    filled($rootPersonIds),
                    fn (Builder $q) => $q->whereNotIn('id', $rootPersonIds)
                )
                ->when(
                    filled($parentPart) && filled($partKindId),
                    fn (Builder $q) => $q->whereDoesntHave('parentParts', fn (Builder $q) => $q
                        ->where('parent_partable_id', $parentPart?->child_partable_id)
                        ->where('parent_partable_type', $parentPart?->child_partable_type)
                        ->where('kind_id', $partKindId)
                    ),
                )
                ->where(fn (Builder $q) => $q
                    ->whereNull('individual_id')
                    ->orWhereDoesntHave('individual', fn ($q) => $q->whereIn('id', $individualsQuery->clone()->select('id')))
                ),
            'mobile_phone',
            $firstName,
            $lastName,
            $phone,
            $email,
        )->toBase();

        return $individualsQuery
            ->unionAll($peopleQuery)
            ->orderByDesc('contact_type')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->limit(self::LIMIT)
            ->get();
    }

    /**
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    private function applyFilters(
        Builder $query,
        string $mobileKey,
        ?string $firstName,
        ?string $lastName,
        ?string $phone,
        ?string $email,
    ): Builder {
        return $query
            ->when(
                filled($firstName),
                fn (Builder $q) => $q->whereRaw('LOWER(first_name) LIKE ?', strtolower($firstName ?? '').'%')
            )
            ->when(
                filled($lastName),
                fn (Builder $q) => $q->whereRaw('LOWER(last_name) LIKE ?', strtolower($lastName ?? '').'%')
            )
            ->when(
                filled($email),
                fn (Builder $q) => $q->whereRaw('LOWER(email) LIKE ?', strtolower($email ?? '').'%')
            )
            ->when(
                filled($phone),
                fn (Builder $q) => $q->where($mobileKey, 'LIKE', $phone.'%')
            );
    }
}
