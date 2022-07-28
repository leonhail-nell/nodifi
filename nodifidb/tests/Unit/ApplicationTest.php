<?php

namespace Tests\Unit;

use App\Models\Application\Application;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;
use Tests\TenantedTestCase;

class ApplicationTest extends TenantedTestCase
{
    /** @test */
    public function it_generates_a_guid_when_creating_a_new_application_record()
    {
        $application = Application::create();

        $this->assertNotNull($application->guid);
        $this->assertTrue(Uuid::isValid($application->guid));
    }

    /** @test */
    public function it_uses_an_existing_guid_if_it_has_been_specified()
    {
        $application = Application::create([
            'guid' => $guid = (string) Str::uuid(),
        ]);

        $this->assertSame($guid, $application->guid);
    }
}
