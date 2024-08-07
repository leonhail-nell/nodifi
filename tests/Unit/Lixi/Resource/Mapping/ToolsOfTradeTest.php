<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ToolsOfTrade;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

uses(Mapping::class)
    ->group('Lixi', 'Lixi-Mapping');

it('correctly maps tool of trade', function () {
    $tool = new ToolsOfTrade($this->fixture('tools-of-trade'));

    Assert::assertArraySubset([
        'make' => 'Sony',
        'model' => 'A6400',
    ], $tool->toNodifi());
});
