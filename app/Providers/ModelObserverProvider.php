<?php

namespace App\Providers;

use App\Models\Application\Loan;
use App\Observers\Application\LoanObserver;
use App\Observers\UserObserver;
use App\User;
use Illuminate\Support\ServiceProvider;

class ModelObserverProvider extends ServiceProvider
{
    public function boot(): void
    {
        Loan::observe(LoanObserver::class);
        User::observe(UserObserver::class);
    }
}
