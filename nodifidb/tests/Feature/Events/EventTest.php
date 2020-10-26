<?php

namespace Tests\Feature\Events;

use Tests\ApiTestCase;
use App\Events\Application\Created;
use App\Events\Application\Submitted;
use App\Http\Helpers\JsonApi\Resources;
use App\Listeners\EmailEventSubscriber;
use App\Listeners\EventLogEventSubscriber;
use App\Listeners\SalesforceEventSubscriber;
use Mockery;
use App\Http\Helpers\Console;

class EventTest extends ApiTestCase
{
    // See other Variables in Parent Class

    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = 'retain';
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];

    protected $debug = false;

    const EVENTS =
            [
                [
                    'subscriber' => EventLogEventSubscriber::class,
                    'event' => Created::class,
                    'listener' => 'create',
                    'event_name' => 'application.created'
                ],
                [
                    'subscriber' => EmailEventSubscriber::class,
                    'event' => Created::class,
                    'listener' => 'applicationCreated',
                    'event_name' => 'application.created'
                ],
                [
                    'subscriber' => SalesforceEventSubscriber::class,
                    'event' => Submitted::class,
                    'listener' => 'applicationSubmitted',
                    'event_name' => 'application.submitted'
                ],
            ];

    // This runs every for testFunction
    public function setUp(): void
    {
        parent::setUp();
    }

    // Add any one time initializations here
    protected function init()
    {
    }

    public function testStart()
    {
        $this->start();
    }

    public function testEventListenerWasTriggered()
    {
        $events = self::EVENTS;

        foreach ($events as $key => $value) {

            $listener = $events[$key]['listener'];
            $event = $events[$key]['event'];
            $subscriber = $events[$key]['subscriber'];
            $event_name = $events[$key]['event_name'];

            // Console::log("Event Name: " . $event_name, $this->debug);

            //check if event exist
            $this->expectsEvents($event);

            //create application tru api
            $response = $this->postRequest('applications');
            $data = json_decode($response->content())->data;
            $application = Resources::getClass('applications')::find($data->id);

            $user = \App\User::find(1);
            //call the listener
            $subscribe = new $subscriber;
            $subscribe->$listener(new $event($user, $application, $event_name));

            Console::log("Event: " . $event, $this->debug);
            Console::log("Listener: " . $subscriber . "@" . $listener, $this->debug);
            Console::log("Data: ". json_encode(['user' => $user->id, 'application' => $application->id,'event_name' => 'application.created'], JSON_PRETTY_PRINT), $this->debug);

            //assert if listener has error / being called
            $response->assertSessionHas('flash-status', 'Success');
        }

        $this->assertTrue(true);
    }

    public function testEnd()
    {
        $this->end();
    }

}

?>