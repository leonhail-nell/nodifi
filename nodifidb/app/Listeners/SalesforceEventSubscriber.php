<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events\FlowStatus\Completed as FlowStatusCompleted;
use App\Events\Lead\Created as LeadCreated;
use Illuminate\Support\Facades\Log;
use App\Jobs\Jitterbit\JitterbitFlowCompleted;
use App\Jobs\Salesforce\FlowCompleted;
use App\Jobs\Salesforce\TicknFlickCompleted;
use App\Jobs\Salesforce\ScenarioCompleted;
use App\Nodifi\Services\MappingService;
use Config;

class SalesforceEventSubscriber implements ShouldQueue
{

    /**
     * Handle application submitted events.
     */
    public function sendFlowCompletedToSalesforce($event)
    {
        $flowStatus = $event->flowStatus;
        $flow = $flowStatus->flow;

        if ($flow->tags()->where('name', 'invite')->exists()) return;

        $flow = $flowStatus->flow;
        $application = $flowStatus->application;

        Log::info('LISTEN sendFlowCompletedToSalesforce ', ['application : ' . $application->id, 'flow : ' . $flow->slug]);

        
        if(Config::get('app.processing_platform') == 'salesforce'){
            dispatch(new FlowCompleted($application,$flow));
        } else {
            dispatch(new JitterbitFlowCompleted($application->id));
        }

    }

    public function sendLeadCreatedToSalesforce($event)
    {
        $lead = $event->lead;
        $application = $lead->application;

        $mapping_ids = $lead->form == 'Tick n Flick' ? ['1-6', '1-7'] : ['1-5'];
        $mappinggService = new MappingService([$application,$mapping_ids]);
        $mappinggService->runProcess();

        switch ($lead->form) {
            case 'Tick n Flick':
                dispatch(new TicknFlickCompleted($lead));
                break;

            case 'Scenario':
                dispatch(new ScenarioCompleted($lead));
                break;

            default:
                # code...
                break;
        }


    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {

        $events->listen(
            FlowStatusCompleted::class,
            'App\Listeners\SalesforceEventSubscriber@sendFlowCompletedToSalesforce'
        );

        $events->listen(
            LeadCreated::class,
            'App\Listeners\SalesforceEventSubscriber@sendLeadCreatedToSalesforce'
        );

    }
}
