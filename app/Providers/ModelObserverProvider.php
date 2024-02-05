<?php

namespace App\Providers;

use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Models\Application\Purchase;
use App\Models\Flex\FlowStatus;
use App\Observers;
use App\User;
use Illuminate\Support\ServiceProvider;

class ModelObserverProvider extends ServiceProvider
{
    public function boot(): void
    {
        User::observe(Observers\UserObserver::class);
        Loan::observe(Observers\Application\LoanObserver::class);
        Person::observe(Observers\Application\PersonObserver::class);
        PrivacyDisclosure::observe(Observers\Application\PrivacyDisclosureObserver::class);
        CreditProposalDisclosure::observe(Observers\Application\CreditProposalDisclosureObserver::class);
        FlowStatus::observe(Observers\Application\FlowStatusObserver::class);
        Purchase::observe(Observers\Application\PurchaseObserver::class);
        Application::observe(Observers\Application\ApplicationObserver::class);
        Lead::observe(Observers\Application\LeadObserver::class);
        Group::observe(Observers\Application\GroupObserver::class);
    }
}
