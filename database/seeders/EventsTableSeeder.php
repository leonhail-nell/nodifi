<?php

namespace Database\Seeders;

use App\Models\Application as Models;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // truncate the events table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('events')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $eventArr = $this->data();

        foreach ($eventArr as $record) {
            Models\Event::updateOrCreate($record);
        }
    }

    private function data()
    {
        // IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE ARRAY.
        //
        // Existing ids must not shift
        // DO NOT insert before or inbetween existing records.
        // DO NOT remove any records (we may add soft deletes / deactivation flags later)

        return [
            [
                'id' => 1,
                'name' => 'users.loggedIn',
            ],
            [
                'id' => 2,
                'name' => 'flows.started',
            ],
            [
                'id' => 3,
                'name' => 'flows.completed',
            ],
            [
                'id' => 4,
                'name' => 'leads.created',
            ],
            [
                'id' => 5,
                'name' => Models\Application::EVENTS['created'], // note: single source of truth.
            ],
            [
                'id' => 6,
                'name' => Models\Bid::generatedPdfEvent(),
            ],
            [
                'id' => 7,
                'name' => Models\Application::EVENTS['invite'],
            ],
            [
                'id' => 8,
                'name' => Models\Application::EVENTS['clone'],
            ],
            [
                'id' => 9,
                'name' => Models\Application::EVENTS['submitted'],
            ],
            [
                'id' => 10,
                'name' => Models\Application::EVENTS['template'],
            ],
            [
                'id' => 11,
                'name' => Models\Application::EVENTS['convert'],
            ],
            [
                'id' => 12,
                'name' => Models\Lead::EVENTS['expand'],
            ],
            [
                'id' => 13,
                'name' => Models\Calculation::createdEvent(),
            ],
            [
                'id' => 14,
                'name' => 'run.email',
            ],
            [
                'id' => 15,
                'name' => 'run.abnLookup',
            ],
            [
                'id' => 16,
                'name' => 'run.glassesGuide',
            ],
            [
                'id' => 17,
                'name' => 'run.quote',
            ],
            [
                'id' => 18,
                'name' => Models\Application::EVENTS['updated'],
            ],
            [
                'id' => 19,
                'name' => Models\Group::EVENTS['created'],
            ],
            [
                'id' => 20,
                'name' => Models\Group::EVENTS['updated'],
            ],
            [
                'id' => 21,
                'name' => Models\Group::EVENTS['deleted'],
            ],
            [
                'id' => 22,
                'name' => 'users.registered',
            ],
            [
                'id' => 23,
                'name' => Models\Commitment::EVENTS['created'],
            ],
            [
                'id' => 24,
                'name' => 'run.registerUser',
            ],
            [
                'id' => 25,
                'name' => 'run.adopt',
            ],
            [
                'id' => 26,
                'name' => Models\Application::EVENTS['adopted'],
            ],
            [
                'id' => 27,
                'name' => 'steps.beforeLoad',
            ],
            [
                'id' => 28,
                'name' => 'components.click',
            ],
            [
                'id' => 30,
                'name' => 'run.lenderSubmit',
            ],
            [
                'id' => 31,
                'name' => 'components.load',
            ],
            [
                'id' => 32,
                'name' => 'simplekyc.request',
            ],
            [
                'id' => 33,
                'name' => 'lenderhub.view',
            ],
            [
                'id' => 34,
                'name' => 'glassesguide.view',
            ],
            [
                'id' => 35,
                'name' => 'serviceability.request',
            ],
            [
                'id' => 36,
                'name' => 'knowledge.view',
            ],
            [
                'id' => 37,
                'name' => 'equifax.enabled',
            ],
        ];
    }
}
