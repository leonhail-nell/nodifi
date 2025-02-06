<?php

namespace App\Providers;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\ApplicationForms\RoleTree\Events\BusinessRemovedFromRoleTree;
use App\ApplicationForms\RoleTree\Listeners\CreateFinancialScorecardRecord;
use App\ApplicationForms\RoleTree\Listeners\RemoveFromConsolidatedGroupScorecard;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\Listeners\AggregateFinancialScorecard;
use App\Calculators\Listeners\SyncLoanCalculator;
use App\Calculators\StructuredPayments\Listeners\PersistAmortisationSchedule;
use App\Listeners\ApplicationEventSubscriber;
use App\Listeners\BidSubscriber;
use App\Listeners\CommitmentEventSubscriber;
use App\Listeners\EventLogEventSubscriber;
use App\Listeners\FlowEventSubscriber;
use App\Listeners\QuoteSettingEventSubscriber;
use App\Listeners\SalesforceEventSubscriber;
use App\Listeners\SalesforceEventSubscriberNonQueue;
use App\Listeners\StepEventSubscriber;
use App\Listeners\Tenant\Group\CarBuyersEventSubscriber;
use App\Listeners\Tenant\Group\LeadifyEventSubscriber;
use App\Listeners\Tenant\Group\PriceMyCarEventSubscriber;
use App\Listeners\UserEventSubscriber;
use App\Listeners\UserLoggedIn;
use App\Listeners\WebhookEventSubscriber;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Laravel\Passport\Events\AccessTokenCreated;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Okta\OktaExtendSocialite;
use SocialiteProviders\SalesForce\SalesForceExtendSocialite;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        AccessTokenCreated::class => [
            UserLoggedIn::class,
        ],
        SocialiteWasCalled::class => [
            // add your listeners (aka providers) here
            OktaExtendSocialite::class.'@handle',
            SalesForceExtendSocialite::class.'@handle',
        ],
        BusinessAddedToRoleTree::class => [
            CreateFinancialScorecardRecord::class,
        ],
        BusinessRemovedFromRoleTree::class => [
            RemoveFromConsolidatedGroupScorecard::class,
        ],
        ApplicationCalculatorWasCreated::class => [
            AggregateFinancialScorecard::class,
            PersistAmortisationSchedule::class,
            SyncLoanCalculator::class,
        ],
        ApplicationCalculatorWasUpdated::class => [
            AggregateFinancialScorecard::class,
            PersistAmortisationSchedule::class,
            SyncLoanCalculator::class,
        ],
    ];

    /**
     * The subscriber classes to register.
     *
     * @var array
     *
     * * note: These are ordered by priority, top to bottom.
     */
    protected $subscribe = [
        UserEventSubscriber::class,
        SalesforceEventSubscriber::class,
        SalesforceEventSubscriberNonQueue::class,
        FlowEventSubscriber::class,
        EventLogEventSubscriber::class,
        ApplicationEventSubscriber::class,
        PriceMyCarEventSubscriber::class,
        StepEventSubscriber::class,
        QuoteSettingEventSubscriber::class,
        CommitmentEventSubscriber::class,
        CarBuyersEventSubscriber::class,
        LeadifyEventSubscriber::class,
        BidSubscriber::class,
        WebhookEventSubscriber::class,
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
