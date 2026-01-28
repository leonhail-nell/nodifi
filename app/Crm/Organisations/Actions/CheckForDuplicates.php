<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Actions;

use App\Actions\Concerns\MocksAction;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use Illuminate\Support\Collection;

class CheckForDuplicates
{
    use MocksAction;

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Crm\Organisation>
     */
    public function __invoke(
        Group $ownedByBrokerGroup,
        ?string $abn = null,
        ?string $acn = null,
        ?string $legalName = null,
        ?string $businessName = null,
    ): Collection {
        if (! $abn && ! $acn && ! $legalName && ! $businessName) {
            return collect();
        }

        return Organisation::query()
            ->where('owning_broker_group_id', $ownedByBrokerGroup->id)
            ->where(fn ($query) => $query
                ->when(filled($abn), fn ($query) => $query->orWhere('abn', $abn))
                ->when(filled($acn), fn ($query) => $query->orWhere('acn', $acn))
                ->when(filled($legalName), fn ($query) => $query->orWhereRaw('LOWER(legal_name) = ? ', strtolower($legalName ?: '')))
                ->when(filled($businessName), fn ($query) => $query->orWhereRaw('LOWER(business_name) = ?', strtolower($businessName ?: '')))
            )
            ->get();
    }
}
