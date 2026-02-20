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
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $phone = null,
        ?string $email = null,
        ?string $middleName = null,
        ?Part $parentPart = null,
        ?string $partKindId = null,
    ): Collection {
        return match (true) {
            $isNodifiUser && $brokerGroup->can_access_new_crm => $this->getNewCrmContacts($application, $brokerGroup, $firstName, $lastName, $phone, $email, $middleName, $parentPart, $partKindId),
            default => $this->applyFilters(
                Person::query()
                    ->where('application_id', $application->id)
                    ->when(
                        filled($parentPart) && filled($partKindId),
                        fn (Builder $q) => $q->whereDoesntHave('parentParts', fn (Builder $q) => $q
                            ->where('parent_partable_id', $parentPart?->child_partable_id)
                            ->where('parent_partable_type', $parentPart?->child_partable_type)
                            ->where('kind_id', $partKindId)
                        ),
                        fn (Builder $q) => $q->whereDoesntHave('parentParts'),
                    ),
                'mobile_phone',
                $firstName,
                $lastName,
                $phone,
                $email,
                $middleName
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
        ?string $firstName,
        ?string $lastName,
        ?string $phone,
        ?string $email,
        ?string $middleName,
        ?Part $parentPart,
        ?string $partKindId,
    ): Collection {
        $inUseIndividualIds = Person::query()
            ->where('application_id', $application->id)
            ->whereNotNull('individual_id')
            ->whereHas('parentParts', function (Builder $q) use ($parentPart, $partKindId) {
                $q->when(
                    filled($parentPart) && filled($partKindId),
                    fn ($query) => $query->where('parent_partable_id', $parentPart?->child_partable_id)
                        ->where('parent_partable_type', $parentPart?->child_partable_type)
                        ->where('kind_id', $partKindId)
                );
            })
            ->select('individual_id');

        $individualsQuery = $this->applyFilters(
            Individual::query()
                ->where('owning_broker_group_id', $brokerGroup->id)
                ->notArchived()
                ->whereNotIn('id', $inUseIndividualIds)
                ->select([
                    'id',
                    DB::raw("'".ApplicableEntityType::Individual->value."' as contact_type"),
                    'first_name',
                    'last_name',
                    'middle_name',
                    'email',
                    'phone',
                ]),
            'phone',
            $firstName,
            $lastName,
            $phone,
            $email,
            $middleName,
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
                ])
                ->where('application_id', $application->id)
                ->when(
                    filled($parentPart) && filled($partKindId),
                    callback: fn (Builder $q) => $q->whereDoesntHave('parentParts', fn (Builder $q) => $q
                        ->where('parent_partable_id', $parentPart?->child_partable_id)
                        ->where('parent_partable_type', $parentPart?->child_partable_type)
                        ->where('kind_id', $partKindId)
                    ),
                    default: fn (Builder $q) => $q->whereDoesntHave('parentParts'),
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
            $middleName,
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
        ?string $middleName,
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
                filled($middleName),
                fn (Builder $q) => $q->whereRaw('LOWER(middle_name) LIKE ?', strtolower($middleName ?? '').'%')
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
