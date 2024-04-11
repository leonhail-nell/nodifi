<?php

declare(strict_types=1);

namespace App\Calculators\StatementOfPosition\Data;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\StatementOfPosition\Requests\StatementOfPositionRequest;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Input extends CalculatorInput
{
    public function __construct(
        #[DataCollectionOf(Applicant::class)]
        public DataCollection $applicants,
        public string $description,
        #[DataCollectionOf(Asset::class)]
        public DataCollection $assets,
        #[DataCollectionOf(Liability::class)]
        public DataCollection $liabilities,
    ) {
    }

    public static function fromRequest(StatementOfPositionRequest $request): self
    {
        return new static(
            applicants: Applicant::collection([[
                'name' => $request->input('nameOfApplicant'),
                'applicantType' => ApplicantType::People,
            ]]),
            description: $request->input('description'),
            assets: Asset::collection($request->input('assets')),
            liabilities: Liability::collection($request->input('liabilities'))
        );
    }
}
