<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Models\Application\Group;
use App\Values\AustralianPhoneNumber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final readonly class CheckForDuplicates
{
    /**
     * @return \Illuminate\Support\Collection<\App\Models\Crm\Individual>
     */
    public function __invoke(
        Group $ownedByBrokerGroup,
        string $firstName,
        string $lastName,
        ?string $phone = null,
        ?string $email = null,
    ): Collection {
        return $ownedByBrokerGroup
            ->individuals()
            ->notArchived()
            ->where(fn (Builder $query) => $query
                ->where(fn (Builder $query) => $query
                    ->whereRaw('LOWER(first_name) = ?', strtolower($firstName))
                    ->whereRaw('LOWER(last_name) = ?', strtolower($lastName)))
                ->when(filled($phone),
                    fn (Builder $query) => $query->orWhere('phone', AustralianPhoneNumber::make($phone ?: '')->value())
                )
                ->when(filled($email),
                    fn (Builder $query) => $query->orWhereRaw('LOWER(email) = ?', strtolower($email ?: ''))
                )
            )
            ->get();
    }
}
