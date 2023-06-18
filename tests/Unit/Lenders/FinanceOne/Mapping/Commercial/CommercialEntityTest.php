<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entity;
use App\Lenders\Integrations\FinanceOne\Enum\State;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
class CommercialEntityTest extends ApplicationSubmissionTest
{
    /** @test */
    public function it_correctly_maps_the_commercial_entity()
    {
        $commercialEntity = Entity::fromBusiness(
            $this->application->primaryBusiness()
        );

        $this->assertSame('85661663681', $commercialEntity->abn);
        $this->assertSame('Test Business', $commercialEntity->predominantBusinessActivity);
        $this->assertSame('Quantum Inc', $commercialEntity->tradingName);

        $this->assertNotNull($commercialEntity->address);
        $this->assertIsObject($commercialEntity->accountant);
    }

    /** @test */
    public function it_correctly_maps_the_commercial_entity_address()
    {
        $commercialEntity = Entity::fromBusiness(
            $this->application->primaryBusiness()
        );

        $this->assertSame('262 Marion Road', $commercialEntity->address->street);
        $this->assertSame('Netley', $commercialEntity->address->suburb);
        $this->assertSame(State::sa(), $commercialEntity->address->state);
        $this->assertEquals(5037, $commercialEntity->address->postcode);
    }
}
