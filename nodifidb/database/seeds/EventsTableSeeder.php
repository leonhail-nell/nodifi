<?php

use App\Http\Helpers\JsonApi\Resources;

use App\Models\Application\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


use App\Models\Application\Application;
use App\Models\Application\EventLog;
use App\Models\Flex\FlowStatus;
use App\User;
use Illuminate\Auth\EloquentUserProvider;

class EventsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        // truncate the organisations table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('events'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $eventArr = $this->data();

        foreach ($eventArr as $record) {
            Event::updateOrcreate($record);
        }
    }

    private function data()
    {

        // IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE ARRAY.
        //
        // Existing ids must not shift
        // DO NOT insert before or inbetween existing records.
        // DO NOT remove any records (we may add soft deletes / deactivation flags later)

        return array(
            [
                'id'   => 1,
                'name' => 'users.loggedIn'
            ],
            [
                'id'   => 2,
                'name' => 'flows.started'
            ],
            [
                'id'   => 3,
                'name' => 'flows.completed'
            ],
            [
                'id'   => 4,
                'name' => 'leads.created'
            ],
        );
    }
}
