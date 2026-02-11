<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Responses\ContactData;
use App\ApplicationForms\Enums\ContactType;
use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final readonly class GetAvailableContacts
{
    private const int LIMIT = 100;

    /**
     * @return array<array-key, ContactData>
     */
    public function __invoke(
        Application $application,
        Group $brokerGroup,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $phone = null,
        ?string $email = null,
        ?string $middleName = null,
    ): array {
        return match ($brokerGroup->crm) {
            Crm::NewCRM => $this->getNewCrmContacts($application, $brokerGroup, $firstName, $lastName, $phone, $email, $middleName),
            default => $this->applyFilters(
                Person::query()
                    ->with('parentParts')
                    ->where('application_id', $application->id)
                    ->whereDoesntHave('parentParts'),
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
                ->get()
                ->map(ContactData::fromPerson(...))
                ->all(),
        };
    }

    /**
     * @return array<array-key, ContactData>
     */
    private function getNewCrmContacts(
        Application $application,
        Group $brokerGroup,
        ?string $firstName,
        ?string $lastName,
        ?string $phone,
        ?string $email,
        ?string $middleName,
    ): array {
        $individualsQuery = $this->applyFilters(
            Individual::query()
                ->where('owning_broker_group_id', $brokerGroup->id)
                ->notArchived()
                ->select([
                    'id',
                    DB::raw("'".ContactType::Individual->value."' as contact_type"),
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
                    DB::raw("'".ContactType::Person->value."' as contact_type"),
                    'first_name',
                    'last_name',
                    'middle_name',
                    'email',
                    'mobile_phone as phone',
                ])
                ->where('application_id', $application->id)
                ->whereDoesntHave('parentParts')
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

        $rows = $individualsQuery
            ->union($peopleQuery)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->limit(self::LIMIT)
            ->get();

        return $rows->map(ContactData::fromRow(...))->all();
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
