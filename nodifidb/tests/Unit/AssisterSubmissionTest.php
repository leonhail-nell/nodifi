<?php

namespace Tests\Unit;

use App\Http\Helpers\JsonApi\Resources;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssisterSubmissionTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_active_assister_submissions()
    {
        $active = FactoryHelpers::factory('assister-submissions')->state('active')->create();
        $inactive = FactoryHelpers::factory('assister-submissions')->state('inactive')->create();

        $this->assertSame(1, Resources::getModel('assister-submissions')->active()->count());
        $this->assertSame($active->id, Resources::getModel('assister-submissions')->active()->first()->id);
    }
}
