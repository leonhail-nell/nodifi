<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition;

use App\Calculators\StatementsOfPosition\Data\AssetLiabilityTotal;
use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\Data\Output;

class StatementOfPosition
{
    public function __invoke(Input $input): Output
    {
        return new Output(
            cash: AssetLiabilityTotal::fromCollection($input->cash->toCollection()),
            property: AssetLiabilityTotal::fromCollection($input->property->toCollection()),
            business: AssetLiabilityTotal::fromCollection($input->business->toCollection()),
            investment: AssetLiabilityTotal::fromCollection($input->investment->toCollection()),
            vehicle: AssetLiabilityTotal::fromCollection($input->vehicle->toCollection()),
            other: AssetLiabilityTotal::fromCollection($input->other->toCollection()),
        );
    }
}
