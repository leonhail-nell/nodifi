<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events\Application\Submitted as AppSubmitted;
use App\Events\FlowStatus\Completed as FlowStatusCompleted;
use App\Events\Lead\Created as LeadCreated;
use App\Events\Lead\Submitted as LeadSubmitted;
use Illuminate\Support\Facades\Log;
use App\Jobs\Jitterbit\JitterbitFlowCompleted;
use App\Jobs\Salesforce\FlowCompleted;
use App\Jobs\Salesforce\LeadCompleted;
use App\Jobs\Salesforce\ScenarioCompleted;
use Config;
use Illuminate\Support\Facades\Auth;

class SalesforceEventSubscriber implements ShouldQueue
{

    /**
     * Handle application submitted events.
     */
    public function sendFlowCompletedToSalesforce($event)
    {
        $flowStatus = $event->flowStatus;
        $flow = $flowStatus->flow;
        $application = $flowStatus->application;
        $authUser = $event->authUser ?? null;

        // * If marketing flow, allow the guest user submitted the app

        if ( strpos($flow->slug, 'flow-') !== false && $application->isGuest() ) {

            Log::debug("This is a Marketing Flow with Guest User. ");

        }else{

            $userSetting = $authUser->userSetting ?? null;
            $_abortCannotSubmit = function () {

                Log::debug('Unable to submit application.');
                return true;
            };

            if (is_null($userSetting) || !$application->accessible('update', $authUser)) $_abortCannotSubmit();

            $canSubmitOwnApp    = $application->isMine($authUser) && $userSetting->can_submit_app_own === 1;
            $canSubmitOthersApp = !$application->isMine($authUser) && $userSetting->can_submit_app_others === 1;

            Log::debug('$canSubmitOwnApp ' . $canSubmitOwnApp);
            Log::debug('$canSubmitOthersApp ' . $canSubmitOthersApp);

            if (!$canSubmitOwnApp && !$canSubmitOthersApp) $_abortCannotSubmit();

        }
        
        $tagInvite = $flow->tags()->where('name', 'invite')->exists();
        $isScenario = $application->leads()->where('form', "Scenario")->exists();
        $isTickNFlick = $application->leads()->where('form', "Tick n Flick")->exists();

        // * If the app originated from a tick n flick, then the b2c app will push to sf.
        // * If the app originated from a scenario, then the b2c app will not push to sf.
        // * If the app originated from a full app, then the b2c app will not push to sf.

        // - isn't the code below just -> $push = $tagInvite ? $isTickNFlick : true;
		$push = false;

        if ($tagInvite) {

	        if ($isTickNFlick) {

		        $push = true;
	        }

        } else {

		    $push = true;

        }

        if ($push) {

            Log::info('LISTEN sendFlowCompletedToSalesforce ', ['application : ' . $application->id, 'flow : ' . $flow->slug]);

            if (Config::get('app.processing_platform') == 'salesforce') {

                event(new AppSubmitted($application, $authUser, [
                    'ip' => $event->ip,
                    'flow' => $flow
                ]));

                $job = new FlowCompleted($application, $flow);
                $job->handle();

            } else {

                $job = new JitterbitFlowCompleted($application->id);
                $job->handle();
            }

           
        } else {

            Log::info('LISTEN sendFlowCompletedToSalesforce. Do Not Push to Salesforce. ', ['application : ' . $application->id, 'isScenario : ' . $isScenario, 'isTickNFlick : ' . $isTickNFlick]);
        }
    }

    public function sendLeadCreatedToSalesforce($event)
    {

        switch ($event->lead->form) {
            case 'Tick n Flick':
            case 'Quick Quote':
            // case 'Pre-Approval':
            // case 'Credit Check':
                $job = new LeadCompleted($event->lead);
                $job->handle();
                break;

            case 'Scenario':
                $job = new ScenarioCompleted($event->lead);
                $job->handle();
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
