<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ToolsOfTrade;
use Illuminate\Foundation\Testing\Assert;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class ToolsOfTradeTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_tool_of_trade()
    {
        $tool = new ToolsOfTrade($this->fixture('tools-of-trade'));

        Assert::assertArraySubset([
            'make' => 'Sony',
            'model' => 'A6400',
        ], $tool->toNodifi());
    }
}
