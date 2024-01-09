<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\ResidentialSituation;
use Tests\TestCase;

class ResidentialSituationTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider itCanCheckIfPropertyOwnerDataProvider
     */
    public function it_can_check_if_property_owner(string $enum, bool $expected): void
    {
        $this->assertEquals($expected, ResidentialSituation::from($enum)->isPropertyOwner());
    }

    public static function itCanCheckIfPropertyOwnerDataProvider(): iterable
    {
        yield [
            'Mortgage - Owner Occupied',
            true,
        ];

        yield [
            'Own Outright',
            true,
        ];

        yield [
            'Employer Provided',
            false,
        ];

        yield [
            'Renter - Agent',
            false,
        ];

        yield [
            'Renter - Private',
            false,
        ];

        yield [
            'Living With Parents',
            false,
        ];

        yield [
            'Boarder',
            false,
        ];
    }
}
