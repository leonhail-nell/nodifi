<?php

declare(strict_types=1);

namespace App\Providers;

use App\Lodata\EloquentEntitySet;
use App\Lodata\Models\Application;
use App\Lodata\Models\FinancialLog;
use App\Lodata\Models\Lead;
use App\Lodata\Models\Part;
use App\Lodata\Models\Purchase;
use App\Lodata\Models\ReferralHub;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Kind;
use App\Models\Application\Lender;
use App\Models\Application\Note;
use App\Models\Application\Person;
use App\User;
use Flat3\Lodata\Facades\Lodata;
use Illuminate\Support\ServiceProvider;

class LodataServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole() && ! $this->app->runningUnitTests()) {
            return;
        }

        // Pre-register all entity sets with Lodata before calling discover() on any of them.
        // This prevents discoverRelationship() from falling back to auto-discovering base
        // Eloquent models (which lack PHP 8 attribute-based property definitions and would
        // trigger DBAL table introspection, failing when tables do not yet exist).
        $entitySets = [
            new EloquentEntitySet(Lender::class),
            new EloquentEntitySet(Application::class),
            new EloquentEntitySet(Lead::class),
            new EloquentEntitySet(Person::class),
            new EloquentEntitySet(Business::class),
            new EloquentEntitySet(User::class),
            new EloquentEntitySet(Group::class),
            new EloquentEntitySet(FinancialLog::class),
            new EloquentEntitySet(Kind::class),
            new EloquentEntitySet(Part::class),
            new EloquentEntitySet(Note::class),
            new EloquentEntitySet(Purchase::class),
            new EloquentEntitySet(ReferralHub::class),
        ];

        foreach ($entitySets as $entitySet) {
            Lodata::add($entitySet);
        }

        foreach ($entitySets as $entitySet) {
            $entitySet->discover();
        }
    }
}
