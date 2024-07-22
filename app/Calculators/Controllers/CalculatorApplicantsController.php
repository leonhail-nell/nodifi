<?php

declare(strict_types=1);

namespace App\Calculators\Controllers;

use App\Calculators\Data\CalculatorApplicantsData;
use App\Calculators\Enums\CalculatorType;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculatorApplicantsController
{
    #[Operation('Get Possible Applicants For Calculator')]
    #[Tag(ApiGroup::Tools->value)]
    #[Response(CalculatorApplicantsData::class)]
    public function __invoke(
        Application $application,
        CalculatorType $calculatorType,
    ) {
        return CalculatorApplicantsData::from(
            PartTree::make($application),
            $calculatorType,
        );
    }
}
