<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Resources\Application;
use PHPUnit\Framework\TestCase;

class ApplicationDtoTest extends TestCase
{
    /**
     * @test
     * @group SimpleKyc
     */
    public function it_generates_a_reference_id_when_not_explicitly_passed_one()
    {
        tap(new Application(['abn' => '12345678901']), function ($application) {
            $this->assertNotNull($application->referenceId);
        });

        tap(new Application(['referenceId' => '']), function ($application) {
            $this->assertNotNull($application->referenceId);
        });
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_overrides_the_reference_id_when_explicitly_passed()
    {
        tap(new Application(['referenceId' => 'this-is-the-reference']), function ($application) {
            $this->assertEquals('this-is-the-reference', $application->referenceId);
        });
    }
}
