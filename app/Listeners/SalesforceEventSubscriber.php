<?php

namespace App\Listeners;

use App\Events\Lead\Created as LeadCreated;
use App\Jobs\Salesforce\FlowCompleted;
use App\Jobs\Salesforce\LeadCompleted;
use App\Jobs\Salesforce\ScenarioCompleted;
use App\Nodifi\Enum\Values\Form;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Log;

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

        // * We want to exit asap if flow from AFX and referredTo shouldn't trigger SF Levin
        if (filled($application->referredTo) && ! $application->referredTo->trigger_assister_submission) {
            Log::debug('Referral hub does not support assister submission.');

            return;
        }

        // * If marketing flow, allow the guest user submitted the app

        if (! $application->isGuest()) {
            $userSetting = $authUser->userSetting ?? null;
            $_abortCannotSubmit = function () {
                Log::debug('Unable to submit application.');

                return true;
            };

            if (is_null($userSetting) || ! $application->accessible('update', $authUser)) {
                $_abortCannotSubmit();
            }

            $canSubmitOwnApp = $application->isMine($authUser) && $userSetting->can_submit_app_own === 1;
            $canSubmitOthersApp = ! $application->isMine($authUser) && $userSetting->can_submit_app_others === 1;

            Log::debug('$canSubmitOwnApp '.$canSubmitOwnApp);
            Log::debug('$canSubmitOthersApp '.$canSubmitOthersApp);

            if (! $canSubmitOwnApp && ! $canSubmitOthersApp) {
                $_abortCannotSubmit();
            }
        }

        $tagInvite = $flow->tags()->where('name', 'invite')->exists();
        $isScenario = $application->leads()->where('form', 'Scenario')->exists();
        $isTickNFlick = $application->hasTickFlick();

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
            Log::info('LISTEN sendFlowCompletedToSalesforce ', ['application : '.$application->id, 'flow : '.$flow->slug]);

            $job = new FlowCompleted($application, $flow, $authUser, $event->ip);
            $job->handle();
        } else {
            Log::info('LISTEN sendFlowCompletedToSalesforce. Do Not Push to Salesforce. ', ['application : '.$application->id, 'isScenario : '.$isScenario, 'isTickNFlick : '.$isTickNFlick]);
        }
    }

    public function sendLeadCreatedToSalesforce($event)
    {
        switch ($event->lead->form) {
            case 'AFX Tick Flick':
            case 'MyCRM Tick Flick':
            case 'Tick n Flick':
            case 'Quick Quote':
            case 'Price My Car':
            case 'Leadify':
            case 'Start Quote':
            case 'Agility Referral':
            case 'Car Buyers':
            case Form::nodifiCx()->value:
                LeadCompleted::dispatch($event);

                break;

            case 'Scenario':
                ScenarioCompleted::dispatch($event);

                break;

            default:
                break;
        }
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(
            LeadCreated::class,
            'App\Listeners\SalesforceEventSubscriber@sendLeadCreatedToSalesforce'
        );
    }
}
