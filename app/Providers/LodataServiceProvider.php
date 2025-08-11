<?php

declare(strict_types=1);

namespace App\Providers;

use App\Lodata\EloquentEntitySet;
use App\Lodata\Models\Application;
use App\Lodata\Models\FinancialLog;
use App\Lodata\Models\Lead;
use App\Lodata\Models\Part;
use App\Lodata\Models\Purchase;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Kind;
use App\Models\Application\Lender;
use App\Models\Application\Note;
use App\Models\Application\Person;
use App\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Stancl\Tenancy\Events\TenancyInitialized;

class LodataServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Event::listen(TenancyInitialized::class, function () {
            (new EloquentEntitySet(Lender::class))->discover();
            (new EloquentEntitySet(Application::class))->discover();
            (new EloquentEntitySet(Lead::class))->discover();
            (new EloquentEntitySet(Person::class))->discover();
            (new EloquentEntitySet(Business::class))->discover();
            (new EloquentEntitySet(User::class))->discover();
            (new EloquentEntitySet(Group::class))->discover();
            (new EloquentEntitySet(FinancialLog::class))->discover();
            (new EloquentEntitySet(Kind::class))->discover();
            (new EloquentEntitySet(Part::class))->discover();
            (new EloquentEntitySet(Note::class))->discover();
            (new EloquentEntitySet(Purchase::class))->discover();
        });
    }
}
