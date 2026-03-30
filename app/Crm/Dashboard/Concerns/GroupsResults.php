<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Concerns;

use App\Models\Application\Group;
use Illuminate\Support\Collection;

trait GroupsResults
{
    /**
     * @param  \Illuminate\Support\Collection<int, \stdClass>  $result
     * @return array<array{0: string, 1: int}>
     */
    public function resultsByIntroducer(Collection $result)
    {
        $introducers = Group::find($result->pluck('category'));

        return $result
            ->map(fn ($row) => [
                $introducers->firstWhere('id', $row->category)?->name ?: 'Unknown Introducer',
                $row->application_count,
            ])
            ->values()
            ->all();
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \stdClass>  $result
     * @return array<array{0: string, 1: int}>
     */
    public function resultsByLeadSource(Collection $result)
    {
        return $result
            ->map(fn ($row) => [
                $row->category ?: 'No Lead Source',
                $row->application_count,
            ])
            ->values()
            ->all();
    }
}
