<?php

namespace Tests\Unit\Lenders\Money3\Mapping\Applicant\Reference;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Reference\SimpleAddress;
use App\Models\Application\Address;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class SimpleAddressTest extends ApplicationSubmissionTest
{
    /**
     * @test
     *
     * @dataProvider stateProvider
     */
    public function it_returns_null_when_state_is_outside_australia(?string $state, bool $expected)
    {
        $this->assertSame($expected, is_null(SimpleAddress::fromModel(Address::factory()->create([
            'state' => $state,
        ]))));
    }

    public function stateProvider(): iterable
    {
        yield 'Australian Capital Territory' => ['Australian Capital Territory', false];
        yield 'New South Wales' => ['New South Wales', false];
        yield 'Northern Territory' => ['Northern Territory', false];
        yield 'Queensland' => ['Queensland', false];
        yield 'South Australia' => ['South Australia', false];
        yield 'Tasmania' => ['Tasmania', false];
        yield 'Victoria' => ['Victoria', false];
        yield 'Western Australia' => ['Western Australia', false];
        yield 'Outside Australia' => ['Outside Australia', true];
        yield 'Florida' => ['Florida', true];
        yield 'Null' => [null, true];
    }
}
