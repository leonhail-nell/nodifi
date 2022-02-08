<?php

namespace Tests\Unit\FAM;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use Tests\TenancyTestCase;

class PrimaryApplicantTest extends TenancyTestCase
{
    // See other Variables in Parent Class

    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database.
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = ['KindsTableSeeder'];

    protected $debug = false;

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

    // ****** Add your testFunctions here ******************************

    public function testRelationships()
    {
        $application = FactoryHelpers::makeResource('applications');
        $people = FactoryHelpers::makeResource('people', [], 3);
        $kind = Resources::getClass('kinds');
        $applicantKind = $kind::where('resource', 'parts')->where('name', 'Applicant')->first();

        $priority = 1;
        $primaryApplicant = null;

        foreach ($people as $person) {
            $person->parentParts()->save(FactoryHelpers::makePart('parent', 'businesses', [
                'priority' => $priority,
            ]));

            $part = $person->parentParts()->first();
            $part->application()->associate($application);
            $part->kind()->associate($applicantKind);
            $part->save();

            if ($priority++ == 1) {
                $primaryApplicant = $person;
                Console::info('Debug Data:', $this->debug);
                Console::log('PrimaryApplicant User ID: '.$primaryApplicant->id, $this->debug);
                Console::log('Part ID: '.$part->id, $this->debug);
            }

            $application->people()->save($person);
        }

        $resultApplicant = $application->primaryApplicant();
        $assertion = $primaryApplicant->id === $resultApplicant->id;

        $this->assertTrue($assertion);
    }

    // ************************************************************

    public function testEnd()
    {
        $this->end();
    }
}
