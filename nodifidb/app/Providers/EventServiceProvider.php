<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Okta\OktaExtendSocialite;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        'Laravel\Passport\Events\AccessTokenCreated' => [
            'App\Listeners\UserLoggedIn',
        ],
        SocialiteWasCalled::class => [
            // add your listeners (aka providers) here
            OktaExtendSocialite::class.'@handle',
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
        'App\Listeners\UserEventSubscriber',
        'App\Listeners\SalesforceEventSubscriber',
        'App\Listeners\SalesforceEventSubscriberNonQueue',
        'App\Listeners\FlowEventSubscriber',
        'App\Listeners\EventLogEventSubscriber',
        'App\Listeners\ApplicationEventSubscriber',
        'App\Listeners\tenant\group\PriceMyCarEventSubscriber',
        'App\Listeners\StepEventSubscriber',
        'App\Listeners\GroupEventSubscriber',
        'App\Listeners\QuoteSettingEventSubscriber',
        'App\Listeners\CommitmentEventSubscriber',
        'App\Listeners\tenant\group\CarBuyersEventSubscriber',
        'App\Listeners\tenant\group\LeadifyEventSubscriber',
        'App\Listeners\BidSubscriber',
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
