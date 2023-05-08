<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Resources\Application;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class ApplicationDtoTest extends TestCase
{
    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_generates_a_reference_id_when_not_explicitly_passed_one(): void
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
     *
     * @group SimpleKyc-Unit
     */
    public function it_overrides_the_reference_id_when_explicitly_passed(): void
    {
        tap(new Application(['referenceId' => 'this-is-the-reference']), function ($application) {
            $this->assertEquals('this-is-the-reference', $application->referenceId);
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_returns_a_new_application_instance_when_setting_the_id(): void
    {
        $original = new Application();

        $application = $original->setId('this-is-the-id');

        $this->assertNotSame($original, $application);
        $this->assertNotSame(spl_object_hash($original), spl_object_hash($application));

        $this->assertNull($original->applicationId);
        $this->assertEquals('this-is-the-id', $application->applicationId);

        $this->assertEquals($original->referenceId, $application->referenceId);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_can_instantiate_an_application_from_an_id(): void
    {
        $application = Application::forId('this-is-the-id');

        $this->assertInstanceOf(Application::class, $application);
        $this->assertEquals('this-is-the-id', $application->applicationId);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_can_instantiate_an_application_from_a_business(): void
    {
        $application = Application::forBusiness('12142682513');

        $this->assertInstanceOf(Application::class, $application);
        $this->assertEquals('12142682513', $application->abn);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_can_instantiate_an_application_from_a_company(): void
    {
        $application = Application::forCompany('142682513');

        $this->assertInstanceOf(Application::class, $application);
        $this->assertEquals('142682513', $application->acn);
    }
}
