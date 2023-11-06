<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entity;
use App\Lenders\Integrations\FinanceOne\Enum\State;
use App\Models\Application\Reference;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
class EntityTest extends ApplicationSubmissionTest
{
    /** @test */
    public function it_correctly_maps_the_entity()
    {
        $entity = Entity::fromBusiness(
            $this->application->primaryBusiness()
        );

        $this->assertSame('85661663681', $entity->abn);
        $this->assertSame('Test Business', $entity->predominantBusinessActivity);
        $this->assertSame('Quantum Inc', $entity->tradingName);
        $this->assertNotNull($entity->accountant);
        $this->assertIsObject($entity->address);
    }

    /** @test */
    public function it_correctly_maps_the_address()
    {
        $entity = Entity::fromBusiness(
            $this->application->primaryBusiness()
        );

        $this->assertIsObject($entity->address);
        $this->assertSame($entity->address->street, '262 Marion Road');
        $this->assertSame($entity->address->suburb, 'Netley');
        $this->assertSame($entity->address->state, State::sa());
        $this->assertSame($entity->address->postcode, '5037');
    }

    /** @test */
    public function it_set_the_address_to_empty_object_if_business_has_no_address()
    {
        $business = $this->application->primaryBusiness();
        $business->addresses->first()->delete();

        $entity = Entity::fromBusiness(
            $business->refresh()
        );

        $this->assertIsObject($entity->address);
        $this->assertNotNull($entity->address);
    }

    /** @test */
    public function it_correctly_maps_the_point_of_contact()
    {
        $this->application->references()->save(
            Reference::factory()->accountant()->create()
        );

        $entity = Entity::fromBusiness(
            $this->application->primaryBusiness()
        );

        $this->assertNotNull($entity->accountant);
        $this->assertSame('Accountant', $entity->accountant->name);
        $this->assertSame('0484371494', $entity->accountant->phone);
        $this->assertSame('accountant@pgatest.com', $entity->accountant->email);
    }
}
