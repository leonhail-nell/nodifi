<?php

declare(strict_types=1);

namespace App\Nodifi\Support\PartTree\Concerns;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Model;
use Illuminate\Support\Collection;

trait InteractsWithPartTree
{
    private static function ownerFingerprint(Model $entity): string
    {
        return (string) match (true) {
            $entity instanceof Application => Application::class.$entity->id,
            $entity instanceof Loan,
            $entity instanceof Person,
            $entity instanceof Business,
            $entity instanceof Reference => Application::class.$entity->application_id,
            $entity instanceof Organisation,
            $entity instanceof Individual => Group::class.$entity->owning_broker_group_id,
            default => '',
        };
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Application\Part>
     */
    private static function parentPartsForModel(?Model $entity): Collection
    {
        return match (true) {
            $entity instanceof Person,
            $entity instanceof Business,
            $entity instanceof Reference,
            $entity instanceof Organisation,
            $entity instanceof Individual => $entity
                ->parentParts
                ->sort(fn (Part $a, Part $b) => ($a->priority ?: INF) <=> ($b->priority ?: INF))
                ->values(),
            default => collect(),
        };
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Models\Application\Part>
     */
    private static function childPartsForModel(?Model $entity): Collection
    {
        return match (true) {
            $entity instanceof Loan,
            $entity instanceof Business,
            $entity instanceof Organisation,
            $entity instanceof Individual => $entity
                ->childParts
                ->sort(fn (Part $a, Part $b) => ($a->priority ?: INF) <=> ($b->priority ?: INF))
                ->values(),
            default => collect(),
        };
    }
}
